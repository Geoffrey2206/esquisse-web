#!/usr/bin/env node
// WP-CLI pour un site Local by Flywheel, sous Windows.
//
// Local n'installe pas `wp` sur le PATH, et chaque site a son PHP et son
// MySQL sur un port dedie. Ce script retrouve le site a partir du dossier
// courant (via sites.json de Local), puis lance le wp-cli.phar de Local avec
// le binaire PHP et le php.ini generes pour CE site — c'est ce php.ini qui
// porte le bon mysqli.default_port.
//
//   node bin/wp-local.mjs plugin list --update=available
//   node bin/wp-local.mjs eval 'echo get_locale();'
//
// Le site doit avoir ete demarre au moins une fois dans Local : le php.ini
// n'existe qu'apres. Ce fichier est un outil de developpement, il ne part
// pas en production (le paquet de deploiement est une liste blanche).

import { spawn } from 'node:child_process';
import { existsSync, readdirSync, readFileSync } from 'node:fs';
import { connect } from 'node:net';
import { homedir } from 'node:os';
import { dirname, join, resolve } from 'node:path';

const echec = (message) => {
  process.stderr.write(`wp-local : ${message}\n`);
  process.exit(1);
};

if (process.platform !== 'win32') {
  echec('ce script vise Local by Flywheel sous Windows. Ailleurs, utiliser le « Site Shell » de Local.');
}

const appData = process.env.APPDATA ?? join(homedir(), 'AppData', 'Roaming');
const localAppData = process.env.LOCALAPPDATA ?? join(homedir(), 'AppData', 'Local');

// --- Racine WordPress : premier parent qui contient wp-config.php ---
let racine = resolve(process.cwd());
while (!existsSync(join(racine, 'wp-config.php'))) {
  const parent = dirname(racine);
  if (parent === racine) echec('aucun wp-config.php dans les dossiers parents.');
  racine = parent;
}

// --- Site Local dont app/public est cette racine ---
const fichierSites = join(appData, 'Local', 'sites.json');
if (!existsSync(fichierSites)) echec(`${fichierSites} introuvable : Local by Flywheel est-il installe ?`);

// Lectures qui echouent par un message, pas par une trace Node.
const lire = (fichier) => {
  try {
    return readFileSync(fichier, 'utf8');
  } catch (e) {
    return echec(`lecture impossible de ${fichier} (${e.code ?? e.message}).`);
  }
};
const lister = (dossier) => {
  try {
    return readdirSync(dossier);
  } catch {
    return [];
  }
};

const normaliser = (p) => resolve(p.replace(/^~(?=$|[\\/])/, homedir())).toLowerCase();
let sites;
try {
  sites = Object.values(JSON.parse(lire(fichierSites)));
} catch {
  echec(`${fichierSites} n'est pas un JSON lisible.`);
}
const site = sites.find((s) => normaliser(join(s.path, 'app', 'public')) === racine.toLowerCase());
if (!site) echec(`aucun site Local ne correspond a ${racine}.`);

// --- php.ini du site, et le binaire PHP qui va avec ---
const ini = join(appData, 'Local', 'run', site.id, 'conf', 'php', 'php.ini');
if (!existsSync(ini)) echec(`php.ini absent pour « ${site.name} » : demarrer le site une fois dans Local.`);

// Le binaire doit etre celui dont le php.ini vise le dossier ext/ : un
// desaccord donne une avalanche de « Unable to load dynamic library » puis
// « extension MySQL manquante ». extension_dir fait foi, sites.json ensuite.
const services = join(appData, 'Local', 'lightning-services');
const extensionDir = lire(ini).match(/^\s*extension_dir\s*=\s*"?([^"\r\n]+)/m)?.[1] ?? '';
const dossierPhp =
  extensionDir.split(/[\\/]/).find((part) => /^php-\d/.test(part)) ??
  lister(services).find((d) => d.startsWith(`php-${site.services?.php?.version}`));
const php = dossierPhp && join(services, dossierPhp, 'bin', 'win64', 'php.exe');
if (!php || !existsSync(php)) echec(`binaire PHP introuvable pour « ${site.name} ».`);

const wpCli = join(localAppData, 'Programs', 'Local', 'resources', 'extraResources', 'bin', 'wp-cli', 'wp-cli.phar');
if (!existsSync(wpCli)) echec(`${wpCli} introuvable.`);

// --- mysqldump sur le PATH pour `wp db export` / `import` ---
// La copie de process.env perd l'insensibilite a la casse de Windows, ou la
// cle s'appelle souvent `Path` : on reprend la cle existante.
const env = { ...process.env };
const clePath = Object.keys(env).find((k) => k.toLowerCase() === 'path') ?? 'PATH';
const versionMysql = site.services?.mysql?.version;
const dossierMysql = versionMysql && lister(services).find((d) => /^(mysql|mariadb)-/.test(d) && d.includes(versionMysql));
if (dossierMysql) env[clePath] = join(services, dossierMysql, 'bin', 'win64', 'bin') + ';' + (env[clePath] ?? '');

const args = process.argv.slice(2);
const port = site.services?.mysql?.ports?.MYSQL?.[0];
// mysqldump ignore le port du php.ini et vise 3306 : on le lui donne.
if (args[0] === 'db' && ['export', 'import'].includes(args[1]) && port && !args.some((a) => a.startsWith('--port'))) {
  args.push('--host=127.0.0.1', `--port=${port}`);
}

// Site arrete dans Local : WP-CLI ne dirait que « erreur de connexion a la
// base », qui fait chercher un probleme de configuration. On le dit, sans
// bloquer : `wp core version` et quelques autres se passent de la base.
const mysqlRepond = await new Promise((ok) => {
  if (!port) return ok(true);
  const sonde = connect({ host: '127.0.0.1', port }, () => (sonde.end(), ok(true)));
  sonde.setTimeout(500, () => (sonde.destroy(), ok(false)));
  sonde.on('error', () => ok(false));
});
if (!mysqlRepond) {
  process.stderr.write(`wp-local : MySQL ne repond pas sur le port ${port} — le site « ${site.name} » est-il demarre dans Local ?\n`);
}

// display_startup_errors=0 : sinon l'avertissement imagick, emis au
// demarrage de PHP, sort sur stdout et pollue toute sortie --porcelain.
const enfant = spawn(php, ['-c', ini, '-d', 'display_startup_errors=0', wpCli, `--path=${racine}`, ...args], {
  env,
  stdio: 'inherit',
});
enfant.on('exit', (code) => process.exit(code ?? 1));
enfant.on('error', (e) => echec(e.message));

