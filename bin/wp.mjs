#!/usr/bin/env node
// WP-CLI, sur la preprod ou en local, avec une seule commande.
//
//   node bin/wp.mjs plugin list                      preprod des qu'elle est configuree, local sinon
//   node bin/wp.mjs --sur=local plugin list          le site Local by Flywheel (wp-local.mjs)
//   node bin/wp.mjs eval-file bin/elementor-dump.php contact
//   node bin/wp.mjs db export - > ../sauvegarde.sql  hors du theme, jamais commitee
//   node bin/wp.mjs --ecrire option update blogname "Nom"
//   node bin/wp.mjs --montrer --ecrire cache flush   affiche ce qui partirait, sans rien lancer
//
// Preprod seulement, jamais la production. Chez OVH, un meme acces SSH ouvre
// les deux sites. Avant chaque commande, dans la meme session :
//   - WordPress doit se declarer `staging` (WP_ENVIRONMENT_TYPE) ;
//   - son adresse doit etre celle de la configuration.
// Sinon la commande ne part pas.
//
// Lecture seule par defaut : seules les commandes de LECTURES passent, et la
// session de base de donnees est ouverte en lecture seule (utile a `eval` et
// `eval-file`, dont le contenu est libre). --ecrire leve cette limite, apres
// une copie de la base dans ~/esw-sauvegardes, hors des dossiers des sites.
// Limite connue : du PHP passe a `eval` peut toujours toucher aux FICHIERS.
//
// Configuration : .wp-staging.json a la racine du theme, ignore par Git.
// Sans ce fichier, la commande en donne le modele.

import { spawn } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { homedir } from 'node:os';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ici = dirname(fileURLToPath(import.meta.url));
const fichierConfig = join(ici, '..', '.wp-staging.json');
const MODELE = {
  hote: 'ssh.exemple.net',
  utilisateur: 'identifiant',
  cle: '~/.ssh/cle_du_projet',
  dossier: 'staging',
  adresse: 'https://staging.exemple.fr',
  php: '/usr/local/php8.4/bin/php',
  wpcli: 'esw-outils/wp-cli.phar',
};

// Commandes sans effet, reconnues par leur debut.
const LECTURES = [
  'cli version', 'cli info', 'core version', 'core check-update', 'core is-installed', 'core verify-checksums',
  'plugin list', 'plugin get', 'plugin status', 'plugin path', 'plugin is-active', 'plugin is-installed', 'plugin verify-checksums',
  'theme list', 'theme get', 'theme status', 'theme path', 'theme is-active', 'theme is-installed',
  'option get', 'option list', 'option pluck', 'post list', 'post get', 'post exists', 'post meta get', 'post meta list', 'post meta pluck',
  'term list', 'term get', 'taxonomy list', 'taxonomy get', 'post-type list', 'post-type get', 'menu list', 'menu item list', 'menu location list',
  'user list', 'user get', 'user meta get', 'user meta list', 'role list', 'cap list', 'comment list', 'comment get', 'comment count',
  'cron event list', 'cron schedule list', 'transient get', 'transient list', 'rewrite list', 'language core list', 'language plugin list',
  'db size', 'db tables', 'db prefix', 'db columns', 'db export', 'eval', 'eval-file', 'help',
];
// Jamais a distance, meme avec --ecrire : la base entiere y passerait.
const INTERDITES = ['db import', 'db reset', 'db drop', 'db create', 'db clean', 'db query', 'db cli', 'site empty', 'shell', 'server'];
// Options globales qui changeraient de site ou contourneraient le controle.
const OPTIONS_INTERDITES = /^(--(path|ssh|http|exec|require|config|skip-wordpress|allow-root)(=|$)|@)/;

const echec = (message, code = 1) => {
  process.stderr.write(`wp : ${message}\n`);
  process.exit(code);
};
const lancer = (commande, args, options = {}) =>
  new Promise((ok) => {
    const enfant = spawn(commande, args, options);
    enfant.on('error', (e) => echec(`${commande} : ${e.message}`));
    options.suivre?.(enfant);
    enfant.on('close', (code) => ok(code ?? 1));
  });

// --- Nos options se placent avant la commande WP-CLI ---
const args = process.argv.slice(2);
let cible = existsSync(fichierConfig) ? 'staging' : 'local';
let ecrire = false;
let montrer = false;
while (args.length) {
  const option = args[0].match(/^--(?:(sur)=(.*)|(ecrire|montrer))$/);
  if (!option) break;
  if (option[1]) cible = option[2];
  if (option[3] === 'ecrire') ecrire = true;
  if (option[3] === 'montrer') montrer = true;
  args.shift();
}
if (!args.length) echec('aucune commande. Exemple : node bin/wp.mjs plugin list');
const egaree = args.find((a) => /^--(sur=.*|ecrire|montrer)$/.test(a));
if (egaree) echec(`${egaree} se place avant la commande : node bin/wp.mjs ${egaree} ${args[0]} …`);
if (!['local', 'staging'].includes(cible)) echec(`cible « ${cible} » inconnue : local ou staging. La production n'est pas accessible d'ici.`);

if (cible === 'local') {
  if (montrer) echec('--montrer ne sert que pour la preprod.');
  process.exit(await lancer(process.execPath, [join(ici, 'wp-local.mjs'), ...args], { stdio: 'inherit' }));
}

// --- Configuration ---
if (!existsSync(fichierConfig)) {
  echec(`preprod non configuree. Creer .wp-staging.json a la racine du theme :\n${JSON.stringify(MODELE, null, 2)}`);
}
let config;
try {
  config = JSON.parse(readFileSync(fichierConfig, 'utf8'));
} catch (e) {
  echec(`.wp-staging.json illisible (${e.message}).`);
}
const manquant = Object.keys(MODELE).filter((cle) => typeof config[cle] !== 'string' || !config[cle]);
if (manquant.length) echec(`.wp-staging.json incomplet : ${manquant.join(', ')}.`);
for (const cle of ['hote', 'utilisateur']) {
  if (!/^[\w.][\w.-]*$/.test(config[cle])) echec(`.wp-staging.json : « ${cle} » invalide.`);
}
if (!/^https?:\/\/[\w.:/-]+$/.test(config.adresse) || !URL.canParse(config.adresse)) {
  echec('.wp-staging.json : « adresse » doit etre complete, https:// compris.');
}

// --- Ce qui a le droit de partir ---
const mots = [];
for (const a of args) {
  if (a.startsWith('-')) break;
  mots.push(a);
}
const commence = (liste) => liste.some((c) => c.split(' ').every((mot, i) => mots[i] === mot));
if (!mots.length) echec('la commande WP-CLI vient avant ses options : plugin list --format=json');
const refusee = args.find((a) => OPTIONS_INTERDITES.test(a));
// Un argument de `eval` ou d'un contenu peut commencer par @ : seul le premier designe un site.
if (refusee && (refusee.startsWith('--') || args[0] === refusee)) echec(`${refusee} n'est pas permis sur la preprod.`);
if (commence(INTERDITES)) echec(`« ${mots.slice(0, 2).join(' ')} » n'est pas permis sur la preprod.`);
if (!ecrire && !commence(LECTURES)) {
  echec(`« ${mots.slice(0, 3).join(' ')} » peut modifier la preprod. Si c'est voulu : node bin/wp.mjs --ecrire ${args.join(' ')}`);
}
if (mots[0] === 'db' && mots[1] === 'export' && args[2] !== '-') {
  echec('sans « - », la base serait ecrite dans le dossier public du site. Utiliser : node bin/wp.mjs db export - > ../sauvegarde.sql');
}

// --- eval-file : le fichier est lu ici et envoye par l'entree standard ---
let entree = '';
if (mots[0] === 'eval-file') {
  if (!args[1] || args[1] === '-') echec('eval-file attend un fichier du poste.');
  if (!existsSync(args[1])) echec(`${args[1]} introuvable.`);
  entree = readFileSync(args[1]);
  args[1] = '-';
}

// --- Commande distante ---
const q = (texte) => `'${String(texte).replaceAll("'", "'\\''")}'`;
// Chemin du serveur, depuis le dossier personnel s'il n'est pas absolu.
const distant = (chemin) => (chemin.startsWith('/') ? q(chemin) : `"$HOME"/${q(chemin.replace(/^~\//, ''))}`);
const adresse = config.adresse.replace(/\/+$/, '');
const hoteSite = new URL(adresse).hostname;
const PRET = 'wp : preprod verifiee';

const controle = [
  "$t = wp_get_environment_type(); $a = untrailingslashit( get_option( 'home' ) );",
  `if ( 'staging' !== $t ) { fwrite( STDERR, "wp : ce site se declare $t et non staging, rien n'est lance.\\n" ); exit( 3 ); }`,
  `if ( ${q(adresse)} !== $a ) { fwrite( STDERR, "wp : ce site est $a, pas celui de la configuration, rien n'est lance.\\n" ); exit( 3 ); }`,
].join(' ');
// muplugins_loaded : la base est ouverte, aucune extension n'a encore tourne.
const lectureSeule = "WP_CLI::add_wp_hook( 'muplugins_loaded', static function () { $GLOBALS['wpdb']->query( 'SET SESSION TRANSACTION READ ONLY' ); }, -9999 );";

const script = [
  `cd ${distant(config.dossier)} || { echo "wp : dossier de la preprod introuvable." >&2; exit 3; }`,
  `[ -f wp-config.php ] || { echo "wp : pas de wp-config.php dans ce dossier." >&2; exit 3; }`,
  `outil=${distant(config.wpcli)}`,
  `[ -f "$outil" ] || { echo "wp : WP-CLI absent du serveur ($outil)." >&2; exit 3; }`,
  `wp() { ${distant(config.php)} -d display_startup_errors=0 "$outil" --path="$PWD" --url=${q(adresse)} "$@"; }`,
  // En lecture seule lui aussi : mal configure, c'est lui qui toucherait un autre site.
  `wp --exec=${q(lectureSeule)} --skip-plugins --skip-themes eval ${q(controle)} </dev/null || exit 3`,
  `echo ${q(PRET)} >&2`,
];
if (ecrire) {
  script.push(
    'umask 077',
    'mkdir -p "$HOME/esw-sauvegardes" || exit 4',
    `copie="$HOME/esw-sauvegardes/"${q(hoteSite)}"-$(date +%Y%m%d-%H%M%S)-$$.sql"`,
    'wp --skip-plugins --skip-themes db export "$copie" --quiet </dev/null && [ -s "$copie" ] && gzip "$copie" || { echo "wp : sauvegarde impossible, rien n\'est lance." >&2; exit 4; }',
    'echo "wp : base copiee dans $copie.gz" >&2',
    // La commande garde les droits de fichiers habituels.
    'umask 022',
  );
}
script.push(`wp ${ecrire ? '' : `--exec=${q(lectureSeule)} `}${args.map(q).join(' ')}`);

if (montrer) {
  process.stdout.write(`${script.join('\n')}\n`);
  process.exit(0);
}

// En base64 : ni guillemets ni accents a proteger entre Windows, ssh et le serveur.
const colis = Buffer.from(script.join('\n')).toString('base64');
const ssh = [
  '-i', config.cle.replace(/^~(?=[\\/])/, homedir()).replaceAll('\\', '/'),
  '-o', 'IdentitiesOnly=yes', '-o', 'BatchMode=yes', '-o', 'ConnectTimeout=20',
  '-T', `${config.utilisateur}@${config.hote}`,
  `bash -c "$(echo ${colis} | base64 -d)"`,
];

// Le serveur coupe parfois la premiere connexion : un second essai, mais
// seulement si la commande n'avait pas commence.
for (let essai = 1; ; essai++) {
  let pret = false;
  const code = await lancer('ssh', ssh, {
    stdio: ['pipe', 'inherit', 'pipe'],
    suivre(enfant) {
      enfant.stdin.on('error', () => {});
      enfant.stdin.end(entree);
      let reste = '';
      const ecrireLigne = (ligne) => {
        if (ligne.trim() === PRET) {
          pret = true;
          return;
        }
        // Ecriture refusee par la lecture seule. WordPress tente toujours de
        // rafraichir ses transients : on les tait, on signale le reste.
        const requete = ligne.match(/READ ONLY transaction\. for query (.*)/)?.[1];
        if (!requete) process.stderr.write(ligne);
        else if (!/_transient_/.test(requete.slice(0, 400))) {
          process.stderr.write(`wp : ecriture refusee, --ecrire absent : ${requete.slice(0, 120)}…\n`);
        }
      };
      enfant.stderr.setEncoding('utf8');
      enfant.stderr.on('data', (morceau) => {
        const lignes = (reste + morceau).split(/(?<=\n)/);
        reste = lignes.at(-1).endsWith('\n') ? '' : lignes.pop();
        lignes.forEach(ecrireLigne);
      });
      enfant.stderr.on('end', () => reste && ecrireLigne(reste));
    },
  });
  if (code !== 255 || pret || essai === 2) {
    process.exitCode = code;
    break;
  }
  process.stderr.write('wp : connexion coupee, second essai…\n');
}
