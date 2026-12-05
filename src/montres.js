// Catalogue de la boutique.
// Chaque montre possède une galerie d'images (images[0] = image principale).
// Pour changer une photo : mets ton fichier dans /public/montres/ et écris "/montres/nom.jpg".
// Les prix sont en FCFA.

const P = 'https://i.pinimg.com/736x/'

// Photos Unsplash (libres de droits), redimensionnées et optimisées.
const U = (id) => `https://images.unsplash.com/photo-${id}?auto=format&fit=crop&w=900&q=80`

// Banque d'images utilisée pour construire les galeries.
const IMAGES = [
  P + '21/71/5c/21715c2fd90a13966c95a039bfa61d9b.jpg',
  P + '84/68/92/84689210bc69b6815b1edb69718de583.jpg',
  P + '5b/fe/f7/5bfef71fc901e53b9a177971b56afba1.jpg',
  P + '42/ba/b8/42bab8d139a6c82fac8f106cfa16661d.jpg',
  P + 'bf/b7/2f/bfb72f13bb4619837c5c855053a570f7.jpg',
  P + '65/c3/64/65c364c43a024e5e9381889a903b9805.jpg',
  P + 'f6/fc/f4/f6fcf4e49291b2006002699e0ef8939a.jpg',
  P + 'da/cc/f5/daccf5fbf21bf638a132ae353c4998f9.jpg',
  P + '25/5e/3d/255e3dba8c4870785b1cd0795cce4d88.jpg',
  P + 'af/81/1f/af811f310132eb3504dbad3a7f0a2579.jpg',
  P + '06/5e/03/065e0321c5fbdbe053d8f382340b2ed5.jpg',
  P + '4d/e8/ec/4de8ecdd29abba045787cf5e0cb3bc83.jpg',
  P + 'b4/15/cf/b415cf7e05e343298167e672a3e35dce.jpg',
  P + '9e/e4/c5/9ee4c59984288b7bf59e2588e54c2fa4.jpg',
  U('1523275335684-37898b6baf30'),
  U('1524592094714-0f0654e20314'),
  U('1547996160-81dfa63595aa'),
  U('1508057198894-247b23fe5ade'),
  U('1522312346375-d1a52e2b99b3'),
  U('1533139502658-0198f920d8e8'),
  U('1434056886845-dac89ffe9b56'),
  U('1508685096489-7aacd43bd3b1'),
  U('1548169874-53e85f753f1e'),
  U('1594534475808-b18fc33b045e'),
  U('1585123334904-845d60e97b29'),
  U('1526045431048-f857369baa09'),
  U('1539874754764-5a96559165b0'),
  U('1612817159949-195b6eb9e31a'),
  U('1619134778706-7015533a6150'),
  U('1622434641406-a158123450f9'),
  U('1620625515032-6ed0c1790c75'),
]

// Construit une galerie de 4 visuels distincts à partir de l'index de base.
function galerie(index) {
  const n = IMAGES.length
  return [
    IMAGES[index % n],
    IMAGES[(index + 7) % n],
    IMAGES[(index + 15) % n],
    IMAGES[(index + 22) % n],
  ]
}

const fiches = [
  {
    id: 1, nom: 'Aurum Étoile', categorie: 'Femme', prix: 85000,
    marque: 'Aurum', genre: 'Femme', materiau: 'Acier plaqué or', bracelet: 'Maille milanaise',
    diametre: 32, mouvement: 'Quartz', etancheite: 30, verre: 'Minéral', garantie: '1 an',
    stock: 8, nouveau: false, couleurs: ['Or', 'Champagne'],
    description: 'Un bracelet doré fin et un cadran délicat moucheté, pensés pour un style raffiné au quotidien. Sa maille milanaise épouse joliment le poignet.',
  },
  {
    id: 2, nom: 'Maison Quartz', categorie: 'Femme', prix: 120000,
    marque: 'Maison', genre: 'Femme', materiau: 'Acier inoxydable', bracelet: 'Acier',
    diametre: 34, mouvement: 'Quartz', etancheite: 50, verre: 'Saphir', garantie: '2 ans',
    stock: 12, nouveau: false, couleurs: ['Argent', 'Blanc'],
    description: 'Montre à quartz en acier, élégante et résistante. Son verre saphir et son boîtier sobre en font une alliée de tous les instants.',
  },
  {
    id: 3, nom: 'Cuff Doré', categorie: 'Femme', prix: 65000,
    marque: 'Aurum', genre: 'Femme', materiau: 'Laiton doré', bracelet: 'Manchette',
    diametre: 28, mouvement: 'Quartz', etancheite: 30, verre: 'Minéral', garantie: '1 an',
    stock: 5, nouveau: false, couleurs: ['Or', 'Ivoire'],
    description: 'Bracelet manchette doré, minimaliste et moderne. Une pièce bijou qui habille le poignet sans effort.',
  },
  {
    id: 4, nom: 'Skeleton Argent', categorie: 'Homme', prix: 95000,
    marque: 'Chronos', genre: 'Homme', materiau: 'Acier', bracelet: 'Cuir',
    diametre: 41, mouvement: 'Automatique', etancheite: 50, verre: 'Saphir', garantie: '2 ans',
    stock: 6, nouveau: false, couleurs: ['Argent', 'Noir'],
    description: 'Cadran squelette argenté, imperméable, pour les hommes d\'affaires. Le mouvement apparent fascine à chaque coup d\'œil.',
  },
  {
    id: 5, nom: 'Grand Prestige', categorie: 'Luxe', prix: 450000,
    marque: 'Aurum', genre: 'Mixte', materiau: 'Or rose 18 carats', bracelet: 'Cuir alligator',
    diametre: 40, mouvement: 'Automatique', etancheite: 100, verre: 'Saphir', garantie: '5 ans',
    stock: 3, nouveau: true, couleurs: ['Or rose', 'Bordeaux'],
    description: 'Pièce de collection au design intemporel. Un garde-temps d\'exception, assemblé à la main et livré dans un écrin.',
  },
  {
    id: 6, nom: 'Noir Absolu', categorie: 'Homme', prix: 78000,
    marque: 'Nocturne', genre: 'Homme', materiau: 'Acier PVD noir', bracelet: 'Acier',
    diametre: 42, mouvement: 'Quartz', etancheite: 50, verre: 'Minéral', garantie: '1 an',
    stock: 10, nouveau: false, couleurs: ['Noir', 'Gris'],
    description: 'Allure sobre et puissante, parfaite pour toutes les occasions. Le traitement PVD noir résiste aux rayures du quotidien.',
  },
  {
    id: 7, nom: 'Héritage Classique', categorie: 'Luxe', prix: 380000,
    marque: 'Maison', genre: 'Mixte', materiau: 'Acier', bracelet: 'Cuir',
    diametre: 39, mouvement: 'Automatique', etancheite: 50, verre: 'Saphir', garantie: '3 ans',
    stock: 4, nouveau: false, couleurs: ['Argent', 'Cognac'],
    description: 'Un classique élégant inspiré des grandes maisons horlogères. Cadran guilloché et aiguilles feuilles pour une lecture raffinée.',
  },
  {
    id: 8, nom: 'Pointer Rond', categorie: 'Homme', prix: 55000,
    marque: 'Chronos', genre: 'Homme', materiau: 'Acier', bracelet: 'Cuir',
    diametre: 40, mouvement: 'Quartz', etancheite: 30, verre: 'Minéral', garantie: '1 an',
    stock: 15, nouveau: false, couleurs: ['Argent', 'Marron'],
    description: 'Boîtier rond et aiguilles nettes, quartz fiable. Un modèle intemporel à prix accessible.',
  },
  {
    id: 9, nom: 'Minimal Blanc', categorie: 'Femme', prix: 72000,
    marque: 'Aurum', genre: 'Femme', materiau: 'Acier', bracelet: 'Cuir blanc',
    diametre: 33, mouvement: 'Quartz', etancheite: 30, verre: 'Minéral', garantie: '1 an',
    stock: 9, nouveau: false, couleurs: ['Blanc', 'Argent'],
    description: 'Design épuré, cadran clair, très facile à porter. La simplicité comme signature.',
  },
  {
    id: 10, nom: 'Soleil d\'Or', categorie: 'Luxe', prix: 320000,
    marque: 'Aurum', genre: 'Femme', materiau: 'Or jaune 18 carats', bracelet: 'Or',
    diametre: 36, mouvement: 'Quartz', etancheite: 50, verre: 'Saphir', garantie: '3 ans',
    stock: 2, nouveau: true, couleurs: ['Or', 'Champagne'],
    description: 'Finitions dorées brillantes pour les grands moments. Un éclat solaire qui capte la lumière à chaque geste.',
  },
  {
    id: 11, nom: 'Urbain Chic', categorie: 'Homme', prix: 68000,
    marque: 'Nocturne', genre: 'Homme', materiau: 'Acier', bracelet: 'Acier',
    diametre: 41, mouvement: 'Quartz', etancheite: 50, verre: 'Minéral', garantie: '1 an',
    stock: 14, nouveau: false, couleurs: ['Argent', 'Noir'],
    description: 'Style urbain et moderne, bracelet confortable. Pensée pour accompagner le rythme de la ville.',
  },
  {
    id: 12, nom: 'Chronos Royal', categorie: 'Luxe', prix: 520000,
    marque: 'Chronos', genre: 'Mixte', materiau: 'Or rose', bracelet: 'Cuir',
    diametre: 42, mouvement: 'Automatique', etancheite: 100, verre: 'Saphir', garantie: '5 ans',
    stock: 1, nouveau: false, couleurs: ['Or rose', 'Noir'],
    description: 'Montre de prestige, le summum de l\'élégance. Mouvement automatique finement décoré et réserve de marche généreuse.',
  },
  {
    id: 13, nom: 'Uhren Edition', categorie: 'Homme', prix: 89000,
    marque: 'Uhren', genre: 'Homme', materiau: 'Acier', bracelet: 'Acier',
    diametre: 40, mouvement: 'Automatique', etancheite: 50, verre: 'Saphir', garantie: '2 ans',
    stock: 7, nouveau: false, couleurs: ['Argent', 'Anthracite'],
    description: 'Précision et sobriété, inspirées de l\'horlogerie allemande. Un design fonctionnel, sans compromis.',
  },
  {
    id: 14, nom: 'Cristal Cosmo', categorie: 'Femme', prix: 150000,
    marque: 'Aurum', genre: 'Femme', materiau: 'Acier', bracelet: 'Cuir',
    diametre: 34, mouvement: 'Quartz', etancheite: 30, verre: 'Saphir', garantie: '2 ans',
    stock: 6, nouveau: true, couleurs: ['Argent', 'Nacré'],
    description: 'Cadran serti de cristaux, éclat et féminité. Chaque pierre est posée à la main pour un scintillement unique.',
  },
  {
    id: 15, nom: 'Éclipse Nuit', categorie: 'Homme', prix: 145000,
    marque: 'Nocturne', genre: 'Homme', materiau: 'Acier PVD', bracelet: 'Caoutchouc',
    diametre: 43, mouvement: 'Automatique', etancheite: 100, verre: 'Saphir', garantie: '2 ans',
    stock: 8, nouveau: true, couleurs: ['Noir', 'Bleu nuit'],
    description: 'Un cadran profond comme une nuit d\'été, souligné d\'index luminescents. Le compagnon des soirées et des voyages.',
  },
  {
    id: 16, nom: 'Rose Poudré', categorie: 'Femme', prix: 98000,
    marque: 'Aurum', genre: 'Femme', materiau: 'Acier rose', bracelet: 'Maille milanaise',
    diametre: 32, mouvement: 'Quartz', etancheite: 30, verre: 'Minéral', garantie: '1 an',
    stock: 11, nouveau: false, couleurs: ['Rose', 'Ivoire'],
    description: 'Des tons poudrés et une maille souple pour une élégance toute en douceur. Facile à associer au quotidien.',
  },
  {
    id: 17, nom: 'Acier Brut', categorie: 'Homme', prix: 165000,
    marque: 'Chronos', genre: 'Homme', materiau: 'Acier brossé', bracelet: 'Acier',
    diametre: 42, mouvement: 'Automatique', etancheite: 100, verre: 'Saphir', garantie: '3 ans',
    stock: 5, nouveau: false, couleurs: ['Argent', 'Bleu'],
    description: 'L\'acier dans toute sa franchise : brossé, massif, indémodable. Une montre qu\'on transmet.',
  },
  {
    id: 18, nom: 'Or Impérial', categorie: 'Luxe', prix: 620000,
    marque: 'Aurum', genre: 'Mixte', materiau: 'Or jaune 24 carats', bracelet: 'Or massif',
    diametre: 38, mouvement: 'Automatique', etancheite: 30, verre: 'Saphir', garantie: '5 ans',
    stock: 1, nouveau: true, couleurs: ['Or', 'Ivoire'],
    description: 'L\'or massif dans sa version la plus somptueuse. Une pièce rare, numérotée, pour les grandes occasions.',
  },
  {
    id: 19, nom: 'Lunaire Automatique', categorie: 'Luxe', prix: 480000,
    marque: 'Maison', genre: 'Mixte', materiau: 'Acier & or', bracelet: 'Cuir',
    diametre: 40, mouvement: 'Automatique', etancheite: 50, verre: 'Saphir', garantie: '5 ans',
    stock: 3, nouveau: false, couleurs: ['Or', 'Bleu nuit'],
    description: 'Complication lunaire et finitions bicolores : le romantisme horloger à l\'état pur. Un cadran qui se contemple.',
  },
  {
    id: 20, nom: 'Sport Aventure', categorie: 'Homme', prix: 112000,
    marque: 'Uhren', genre: 'Homme', materiau: 'Titane', bracelet: 'Caoutchouc',
    diametre: 44, mouvement: 'Quartz', etancheite: 200, verre: 'Saphir', garantie: '2 ans',
    stock: 13, nouveau: false, couleurs: ['Titane', 'Orange'],
    description: 'Légère, robuste et étanche jusqu\'à 200 m. Conçue pour l\'action, sans sacrifier l\'allure.',
  },
  {
    id: 21, nom: 'Perle Fine', categorie: 'Femme', prix: 135000,
    marque: 'Aurum', genre: 'Femme', materiau: 'Acier', bracelet: 'Cuir',
    diametre: 30, mouvement: 'Quartz', etancheite: 30, verre: 'Saphir', garantie: '2 ans',
    stock: 7, nouveau: false, couleurs: ['Nacré', 'Argent'],
    description: 'Un cadran perle et un boîtier fin, pour une féminité discrète et lumineuse. Le détail qui change tout.',
  },
  {
    id: 22, nom: 'Carré Moderne', categorie: 'Femme', prix: 76000,
    marque: 'Nocturne', genre: 'Femme', materiau: 'Acier', bracelet: 'Acier',
    diametre: 29, mouvement: 'Quartz', etancheite: 30, verre: 'Minéral', garantie: '1 an',
    stock: 10, nouveau: false, couleurs: ['Argent', 'Blanc'],
    description: 'Un boîtier carré aux lignes graphiques, pour un style résolument contemporain. Audacieux mais toujours chic.',
  },
  {
    id: 23, nom: 'Prestige Squelette', categorie: 'Homme', prix: 275000,
    marque: 'Chronos', genre: 'Homme', materiau: 'Acier', bracelet: 'Cuir',
    diametre: 41, mouvement: 'Automatique', etancheite: 50, verre: 'Saphir', garantie: '3 ans',
    stock: 4, nouveau: false, couleurs: ['Anthracite', 'Cognac'],
    description: 'Le mécanisme à nu, une célébration du savoir-faire horloger. Chaque pont est décoré et anglé.',
  },
  {
    id: 24, nom: 'Éclat Nacré', categorie: 'Femme', prix: 158000,
    marque: 'Maison', genre: 'Femme', materiau: 'Acier', bracelet: 'Nacre & cuir',
    diametre: 33, mouvement: 'Quartz', etancheite: 30, verre: 'Saphir', garantie: '2 ans',
    stock: 6, nouveau: true, couleurs: ['Nacré', 'Rose'],
    description: 'Un cadran en nacre véritable qui change de reflets selon la lumière. Une pièce délicate et singulière.',
  },
]

export const montres = fiches.map((montre, index) => {
  const images = galerie(index)
  return { ...montre, image: images[0], images }
})
