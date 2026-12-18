-- =====================================================================
-- Vinyland : données du catalogue (à importer APRÈS schema.sql)
-- =====================================================================
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. Les portes (couleurs reprises de charte.css)
-- ---------------------------------------------------------------------
INSERT INTO porte (id, nom, slug, description, couleur, ordre, publiee) VALUES
  (1, 'Pop', 'pop',
   'La porte Pop va des tubes disco des années 1970 à la pop des années 2020.',
   '#EB1F72', 1, TRUE),
  (2, 'Rock', 'rock',
   'La porte Rock traverse soixante ans de rock, des Rolling Stones de 1966 aux Arctic Monkeys.',
   '#D8B42C', 2, TRUE),
  (3, 'Électro', 'electro',
   'La porte Électro mêle la French touch et l''électro britannique, des clubs aux ambiances planantes.',
   '#21DBF4', 3, TRUE),
  (4, 'Rap', 'rap',
   'La porte Rap réunit le rap américain des années 1990 à 2010 et trois générations de rap français.',
   '#E9B44C', 4, TRUE);

-- Portes voisines (RG09) : on les ajoute après, car une porte
-- ne peut pointer que vers une porte qui existe déjà.
UPDATE porte SET porte_voisine_id = 3 WHERE id = 1; -- Pop    → Électro
UPDATE porte SET porte_voisine_id = 1 WHERE id = 2; -- Rock   → Pop
UPDATE porte SET porte_voisine_id = 1 WHERE id = 3; -- Électro → Pop
UPDATE porte SET porte_voisine_id = 3 WHERE id = 4; -- Rap    → Électro

-- ---------------------------------------------------------------------
-- 2. Les humeurs du comptoir, avec leur porte conseillée
--    (tableau « Humeurs et portes conseillées » du catalogue)
-- ---------------------------------------------------------------------
INSERT INTO humeur (id, libelle, porte_conseillee_id) VALUES
  (1, 'Se poser',      3),  -- → Électro
  (2, 'Bosser',        4),  -- → Rap
  (3, 'Faire la fête', 1),  -- → Pop
  (4, 'Nostalgie',     2);  -- → Rock

-- ---------------------------------------------------------------------
-- 3. Les artistes
--    numero_bac = place du bac dans la pièce (1 à 5)
-- ---------------------------------------------------------------------

-- Porte Pop (porte_id = 1)
INSERT INTO artiste (id, porte_id, nom, biographie, numero_bac, source) VALUES
  (1, 1, 'Michael Jackson',
   'Michael Jackson a grandi sur scène avec ses frères, au sein des Jackson 5. En 1982, il sort Thriller, l’album qui réunit Billie Jean et Human Nature.',
   1, 'Wikipédia – Billie Jean'),
  (2, 1, 'Dua Lipa',
   'Née à Londres en 1995 dans une famille d’origine albanaise, Dua Lipa puise dans le disco et la pop des années 1980 pour son deuxième album, Future Nostalgia (2020).',
   2, 'Wikipédia – Future Nostalgia'),
  (3, 1, 'ABBA',
   'Les initiales d’Agnetha, Björn, Benny et Anni-Frid forment le nom d’ABBA. En 1974, le quatuor suédois remporte l’Eurovision avec Waterloo.',
   3, 'Wikipédia – Gimme! Gimme! Gimme!'),
  (4, 1, 'Angèle',
   'En 2018, la chanteuse belge Angèle sort son premier album, Brol. Elle y aborde avec humour des sujets aussi quotidiens que le sexisme ou la place des réseaux sociaux.',
   4, 'L''Éclaireur Fnac'),
  (5, 1, 'The Weeknd',
   'Derrière The Weeknd, on trouve Abel Tesfaye, un chanteur originaire de Toronto. Sur After Hours (2020), sa voix R&B se mêle aux synthés des années 1980.',
   5, 'Wikipédia – The Weeknd');

-- Porte Rock (porte_id = 2)
INSERT INTO artiste (id, porte_id, nom, biographie, numero_bac, source) VALUES
  (6, 2, 'Arctic Monkeys',
   'Les Arctic Monkeys se forment à Sheffield en 2002 autour du chanteur Alex Turner. Entre Humbug et AM, leurs guitares prennent un son plus lourd et les tempos ralentissent.',
   1, 'Wikipédia – Arctic Monkeys'),
  (7, 2, 'Téléphone',
   'En 1976, Jean-Louis Aubert, Louis Bertignac, Corine Marienneau et Richard Kolinka forment Téléphone à Paris. Pendant dix ans, le groupe défend un rock chanté en français.',
   2, 'Larousse – Téléphone'),
  (8, 2, 'Nirvana',
   'Originaire de l’État de Washington, Nirvana devient l’un des groupes phares du grunge. En 1991, Nevermind fait connaître la voix de Kurt Cobain au grand public.',
   3, 'Wikipédia – Come as You Are'),
  (9, 2, 'The Rolling Stones',
   'Les Rolling Stones se forment à Londres en 1962. Plus de soixante ans séparent leurs premiers concerts de la sortie de Hackney Diamonds en 2023.',
   4, 'Wikipédia – Paint It Black'),
  (10, 2, 'Queen',
   'Chez Queen, la voix de Freddie Mercury et la guitare de Brian May côtoient la basse de John Deacon et la batterie de Roger Taylor. Tous les quatre ont écrit pour le groupe.',
   5, 'Wikipédia – Say It''s Not True');

-- Porte Électro (porte_id = 3)
INSERT INTO artiste (id, porte_id, nom, biographie, numero_bac, source) VALUES
  (11, 3, 'Daft Punk',
   'Thomas Bangalter et Guy-Manuel de Homem-Christo forment Daft Punk à Paris. Les casques de robots deviennent leur signe distinctif à l’époque de Discovery. Le duo se sépare en 2021.',
   1, 'Wikipédia – One More Time'),
  (12, 3, 'Justice',
   'Gaspard Augé et Xavier de Rosnay forment Justice. Sur leur premier album, †, sorti en 2007 chez Ed Banger, les basses saturées côtoient des mélodies disco.',
   2, 'Wikipédia – Justice'),
  (13, 3, 'The Chemical Brothers',
   'Dans les années 1990, Tom Rowlands et Ed Simons participent à l’essor du big beat britannique. Sous le nom de The Chemical Brothers, ils mêlent samples, synthés et rythmes hip-hop.',
   3, 'Wikipédia – Block Rockin'' Beats'),
  (14, 3, 'Air',
   'Nicolas Godin et Jean-Benoît Dunckel se rencontrent à Versailles. En 1998, le duo français Air publie Moon Safari, où les synthés se mêlent aux guitares et aux basses électriques.',
   4, 'Wikipédia – Air'),
  (15, 3, 'Bonobo',
   'Bonobo est le nom de scène du producteur britannique Simon Green. Dans ses compositions électroniques, on entend des instruments à cordes, des percussions et des fragments de voix.',
   5, 'Wikipédia – Bonobo');

-- Porte Rap (porte_id = 4)
INSERT INTO artiste (id, porte_id, nom, biographie, numero_bac, source) VALUES
  (16, 4, 'Eminem',
   'Marshall Mathers, alias Eminem, grandit dans la région de Detroit. Ses textes mêlent récits personnels et personnages fictifs, comme son alter ego Slim Shady.',
   1, 'Wikipédia – Eminem'),
  (17, 4, 'Kendrick Lamar',
   'Originaire de Compton, en Californie, Kendrick Lamar raconte son quartier à travers plusieurs voix et personnages. En 2018, son album DAMN. lui vaut le prix Pulitzer de musique.',
   2, 'Wikipédia – Humble'),
  (18, 4, 'Nas',
   'Nas grandit à Queensbridge, dans le Queens à New York. Il a vingt ans quand paraît Illmatic, son premier album, en 1994. Il y raconte le quotidien de son quartier.',
   3, 'Wikipédia – Illmatic'),
  (19, 4, 'Suprême NTM',
   'JoeyStarr et Kool Shen forment Suprême NTM en Seine-Saint-Denis. En 1998, le duo réunit Ma Benz et Laisse pas traîner ton fils sur l’album qui porte son nom.',
   4, 'Wikipédia – Suprême NTM (album)'),
  (20, 4, 'Orelsan',
   'Né à Alençon en 1982, Orelsan se fait connaître sur Internet depuis Caen. Dans ses premiers morceaux, il raconte les déboires d’un jeune adulte avec beaucoup d’autodérision.',
   5, 'Wikipédia – Orelsan');

-- ---------------------------------------------------------------------
-- 4. Les disques (table album)
--    Un disque = un 45 tours = un seul titre (RG03).
--    humeur_id : 1 Se poser, 2 Bosser, 3 Faire la fête, 4 Nostalgie
--    La pochette est l'adresse d'image fournie par Spotify (CF1).
-- ---------------------------------------------------------------------

-- Porte Pop
INSERT INTO album (id, artiste_id, titre, annee, pochette_url, histoire, humeur_id, publie) VALUES
  -- Michael Jackson (artiste 1)
  (1, 1, 'Billie Jean', 1983,
   'https://i.scdn.co/image/ab67616d0000b27332a7d87248d1b75463483df5',
   'Sur une ligne de basse qui tourne en boucle, le narrateur conteste être le père d’un enfant. En 1983, c’est sur Billie Jean que Michael Jackson présente son moonwalk à la télévision américaine.',
   4, TRUE),
  (2, 1, 'Human Nature', 1983,
   'https://i.scdn.co/image/ab67616d0000b27332a7d87248d1b75463483df5',
   'Steve Porcaro, claviériste de Toto, et John Bettis ont coécrit cette ballade de Thriller. Au fil des couplets, un homme regarde la ville de nuit et rêve de sortir.',
   1, TRUE),
  -- Dua Lipa (artiste 2)
  (3, 2, 'Go Easy', 2026,
   'https://i.scdn.co/image/ab67616d0000b2737f62c9c136c0ab9ef78f2d15',
   'Dua Lipa signe Go Easy pour la bande originale de Grand Theft Auto VI. Le morceau paraît en single le 19 novembre 2026.',
   2, TRUE),
  (4, 2, 'Hallucinate', 2020,
   'https://i.scdn.co/image/ab67616d0000b273bb1e7090e662ce98b0e1b4c0',
   'Dans le clip de Hallucinate, Dua Lipa devient un personnage de dessin animé. Les décors changent au rythme de ce morceau disco-house de Future Nostalgia.',
   3, TRUE),
  -- ABBA (artiste 3)
  (5, 3, 'Gimme! Gimme! Gimme! (A Man After Midnight)', 1979,
   'https://i.scdn.co/image/ab67616d0000b273f7ecaf9daf2c1d5ca89f7312',
   'Le motif de synthé qui ouvre ce single d’ABBA a eu une seconde vie. En 2005, Madonna en a repris un extrait pour Hung Up.',
   4, TRUE),
  (6, 3, 'Lovers (Live a Little Longer)', 1979,
   'https://i.scdn.co/image/ab67616d0000b273aa22899360d8ba6704732dec',
   'Et si tomber amoureux permettait de vivre plus longtemps ? Sur l’album Voulez-Vous, ABBA transforme cette hypothèse en refrain disco.',
   3, TRUE),
  -- Angèle (artiste 4)
  (7, 4, 'Balance ton quoi', 2019,
   'https://i.scdn.co/image/ab67616d0000b273ae5b7152fca455d75863b065',
   'Le titre détourne le mot-dièse #BalanceTonPorc. Sur une mélodie légère, Angèle reprend des remarques sexistes du quotidien pour en souligner l’absurdité.',
   3, TRUE),
  (8, 4, 'Amour, haine et danger', 2022,
   'https://i.scdn.co/image/ab67616d0000b2735f5b01154a6153fb916bd257',
   'À qui Angèle s’adresse-t-elle avec autant de tendresse et d’agacement ? À son téléphone, qui lui permet de rester en contact avec ses proches tout en accaparant son attention.',
   1, TRUE),
  -- The Weeknd (artiste 5)
  (9, 5, 'Blinding Lights', 2019,
   'https://i.scdn.co/image/ab67616d0000b2732c7116f869961f07b74ccf43',
   'Dès les premières secondes, un motif de synthé donne le ton. En 2025, Blinding Lights devient le premier morceau à franchir les cinq milliards d’écoutes sur Spotify.',
   4, TRUE),
  (10, 5, 'Rockin''', 2017,
   'https://i.scdn.co/image/ab67616d0000b2734718e2b124f79258be7bc452',
   'Paru sur Starboy en 2016, Rockin’ est diffusé en single en France en 2017. Le morceau emprunte à la house son rythme régulier et sa basse dansante.',
   3, TRUE);

-- Porte Rock
INSERT INTO album (id, artiste_id, titre, annee, pochette_url, histoire, humeur_id, publie) VALUES
  -- Arctic Monkeys (artiste 6)
  (11, 6, 'Do I Wanna Know?', 2013,
   'https://i.scdn.co/image/ab67616d0000b2734ae1c4c5c45aabe565499163',
   'Un riff de guitare lent et lourd ouvre AM. Alex Turner y joue le rôle d’un homme qui se demande si la personne à laquelle il pense partage ses sentiments.',
   4, TRUE),
  (12, 6, 'The Jeweller''s Hands', 2009,
   'https://i.scdn.co/image/ab67616d0000b273f65d720a5d70dbb93e96d528',
   'Humbug se termine sur ce morceau à l’atmosphère sombre. Dans les dernières minutes, les voix se superposent et le même motif revient jusqu’à la fin.',
   1, TRUE),
  -- Téléphone (artiste 7)
  (13, 7, 'Un autre monde', 1984,
   'https://i.scdn.co/image/ab67616d0000b273d98047f35bb12e27111f27b0',
   'Dans Un autre monde, Jean-Louis Aubert rêve de changer de vie. La chanson donne son nom au dernier album studio de Téléphone, paru en 1984.',
   4, TRUE),
  (14, 7, 'Hygiaphone', 1977,
   'https://i.scdn.co/image/ab67616d0000b27311d225dda9014db7ae574208',
   'En 1977, Téléphone vend à la sortie de ses concerts un 45 tours enregistré en public. Hygiaphone tire son nom de la vitre qui sépare l’employé du guichet et le client.',
   3, TRUE),
  -- Nirvana (artiste 8)
  (15, 8, 'Come As You Are', 1992,
   'https://i.scdn.co/image/ab67616d0000b273e175a19e530c898d167d39bf',
   'Le riff de guitare aux sonorités aquatiques revient tout au long du morceau. Come As You Are est le deuxième single tiré de Nevermind, après Smells Like Teen Spirit.',
   4, TRUE),
  (16, 8, 'Dumb', 1993,
   'https://i.scdn.co/image/ab67616d0000b273c4f52ef8782f0e8ede4c1aaf',
   'Sur Dumb, le violoncelle accompagne la voix de Kurt Cobain. Cette pause mélancolique au milieu d’In Utero contraste avec les guitares saturées du reste de l’album.',
   1, TRUE),
  -- The Rolling Stones (artiste 9)
  (17, 9, 'Paint It Black', 1966,
   'https://i.scdn.co/image/ab67616d0000b273bad7062c3fd2f2d037989694',
   'Le son qui ouvre Paint It Black vient d’un sitar, un instrument à cordes indien joué par Brian Jones. Le morceau atteint la première place des classements britanniques et américains.',
   4, TRUE),
  (18, 9, 'Driving Too Fast', 2005,
   'https://i.scdn.co/image/ab67616d0000b273898c21f08d5953c2a1e22f1c',
   'Sur A Bigger Bang, Mick Jagger raconte une course en voiture qui menace de mal finir. Les guitares et la batterie maintiennent la tension jusqu’au dernier refrain.',
   2, TRUE),
  -- Queen (artiste 10)
  (19, 10, 'Another One Bites the Dust', 1980,
   'https://i.scdn.co/image/ab67616d0000b2730cb397024b7a1185c070d65a',
   'John Deacon a écrit ce morceau pour Queen. Dès les premières mesures, sa ligne de basse donne le rythme et accompagne Freddie Mercury jusqu’au dernier refrain.',
   3, TRUE),
  (20, 10, 'Say It''s Not True', 2007,
   'https://i.scdn.co/image/ab67616d0000b273b38e86e3e9fc4a0b51f3c447',
   'En 2007, Queen et Paul Rodgers proposent ce titre de Roger Taylor en téléchargement gratuit pour 46664, la campagne de Nelson Mandela contre le VIH.',
   1, TRUE);

-- Porte Électro
INSERT INTO album (id, artiste_id, titre, annee, pochette_url, histoire, humeur_id, publie) VALUES
  -- Daft Punk (artiste 11)
  (21, 11, 'One More Time', 2000,
   'https://i.scdn.co/image/ab67616d0000b2731e81bff9807a9e629fce5ade',
   'Sorti en 2000, One More Time annonce Discovery, qui paraît l’année suivante. La voix de Romanthony, transformée par les effets, donne au refrain son timbre si particulier.',
   4, TRUE),
  (22, 11, 'Veridis Quo', 2001,
   'https://i.scdn.co/image/ab67616d0000b2731e81bff9807a9e629fce5ade',
   'Sur cet instrumental de Discovery, une courte mélodie tourne en boucle. Écoute les couches de synthé qui viennent peu à peu s’ajouter autour d’elle.',
   1, TRUE),
  -- Justice (artiste 12)
  (23, 12, 'D.A.N.C.E.', 2007,
   'https://i.scdn.co/image/ab67616d0000b2731c0bcf8b536295438d26c70d',
   'Pour rendre hommage à Michael Jackson, Justice fait chanter un chœur d’enfants. Dans le clip, les motifs des tee-shirts du duo s’animent au fil de la chanson.',
   3, TRUE),
  (24, 12, 'Genesis', 2007,
   'https://i.scdn.co/image/ab67616d0000b2731c0bcf8b536295438d26c70d',
   'Le premier album de Justice s’ouvre sur Genesis. Après les premières mesures aux accents orchestraux, les basses saturées prennent toute la place.',
   2, TRUE),
  -- The Chemical Brothers (artiste 13)
  (25, 13, 'Block Rockin'' Beats', 1997,
   'https://i.scdn.co/image/ab67616d0000b273395f05af6e3816f2adf21674',
   'En 1997, Block Rockin’ Beats entre directement en tête des ventes britanniques. Le duo décroche ensuite un Grammy pour cette performance rock instrumentale.',
   3, TRUE),
  (26, 13, 'Galvanize', 2004,
   'https://i.scdn.co/image/ab67616d0000b273275d126a25e930f9a60ab823',
   'Sur Galvanize, le rappeur américain Q-Tip répond à un motif de cordes qui revient tout au long du morceau. Le single précède l’album Push the Button, paru en 2005.',
   2, TRUE),
  -- Air (artiste 14)
  (27, 14, 'Sexy Boy', 1998,
   'https://i.scdn.co/image/ab67616d0000b273f175f7e9aa80290164db00a3',
   'Sur Sexy Boy, le duo Air répète les deux mots du titre comme un slogan. Les voix déformées se mêlent à la basse, à la guitare et aux synthétiseurs.',
   1, TRUE),
  (28, 14, 'La Femme d''argent', 1998,
   'https://i.scdn.co/image/ab67616d0000b2737f4dc15877a3c43f611a2709',
   'Moon Safari s’ouvre sur plus de sept minutes sans paroles. La basse dessine une mélodie que les claviers accompagnent, puis reprennent à leur manière.',
   1, TRUE),
  -- Bonobo (artiste 15)
  (29, 15, 'Kiara', 2010,
   'https://i.scdn.co/image/ab67616d0000b273e94ceb850397650d0664dda8',
   'Dans les premières secondes de Kiara, on entend surtout les cordes. Bonobo les découpe ensuite pour les faire dialoguer avec les percussions sur l’album Black Sands.',
   1, TRUE),
  (30, 15, 'Kerala', 2016,
   'https://i.scdn.co/image/ab67616d0000b27355fa09a768d1ef5ea5d279f9',
   'Pour annoncer Migration en 2016, Bonobo dévoile Kerala. Il y découpe un extrait de la voix de Brandy pour en faire un motif rythmique.',
   2, TRUE);

-- Porte Rap
INSERT INTO album (id, artiste_id, titre, annee, pochette_url, histoire, humeur_id, publie) VALUES
  -- Eminem (artiste 16)
  (31, 16, 'Lose Yourself', 2002,
   'https://i.scdn.co/image/ab67616d0000b273aacb8a569d4b3ce069dd8242',
   'Eminem écrit Lose Yourself pour 8 Mile, le film dans lequel il tient le rôle principal. En 2003, le morceau remporte l’Oscar de la meilleure chanson originale.',
   2, TRUE),
  (32, 16, 'No Apologies', 2006,
   'https://i.scdn.co/image/ab67616d0000b273c8a1af55ccd0cf6fe7846042',
   'Sur quelques notes de piano, Eminem répond à ceux qui critiquent sa musique et sa vie privée. No Apologies clôt la compilation Eminem Presents: The Re-Up.',
   1, TRUE),
  -- Kendrick Lamar (artiste 17)
  (33, 17, 'HUMBLE.', 2017,
   'https://i.scdn.co/image/ab67616d0000b2738b52c6b9bc4e43d873869699',
   'Quelques notes de piano scandent le morceau et laissent de la place aux changements de débit de Kendrick Lamar. HUMBLE. paraît en mars 2017, juste avant l’album DAMN.',
   2, TRUE),
  (34, 17, 'Sing About Me, I''m Dying of Thirst', 2012,
   'https://i.scdn.co/image/ab67616d0000b273d58e537cea05c2156792c53d',
   'En douze minutes, Kendrick Lamar fait entendre plusieurs voix de Compton. À mi-parcours, le rythme change et le récit bascule de Sing About Me à I’m Dying of Thirst.',
   1, TRUE),
  -- Nas (artiste 18)
  (35, 18, 'N.Y. State of Mind', 1994,
   'https://i.scdn.co/image/ab67616d0000b27371d840defb002ed3b180f7cd',
   'Après l’introduction The Genesis, Nas ouvre son récit des rues de New York sur une boucle de piano produite par DJ Premier.',
   2, TRUE),
  (36, 18, 'The World Is Yours', 1994,
   'https://i.scdn.co/image/ab67616d0000b27371d840defb002ed3b180f7cd',
   'Pete Rock signe la production et chante le refrain de ce morceau d’Illmatic. À la question de savoir à qui appartient le monde, Nas donne plusieurs réponses au fil des couplets.',
   4, TRUE),
  -- Suprême NTM (artiste 19)
  (37, 19, 'Ma Benz', 1998,
   'https://i.scdn.co/image/ab67616d0000b27329f191a8b944b3b3f15672f7',
   'Sur Ma Benz, JoeyStarr et Kool Shen invitent Lord Kossity. Sa voix grave et ses influences dancehall donnent au refrain une couleur particulière. Les paroles sont explicites.',
   3, TRUE),
  (38, 19, 'Laisse pas traîner ton fils', 1998,
   'https://i.scdn.co/image/ab67616d0000b27329f191a8b944b3b3f15672f7',
   'JoeyStarr et Kool Shen s’adressent aux parents et décrivent ce qui peut arriver à un jeune livré à lui-même. Le morceau figure sur leur album Suprême NTM de 1998.',
   4, TRUE),
  -- Orelsan (artiste 20)
  (39, 20, 'Changement', 2008,
   'https://i.scdn.co/image/ab67616d0000b2731347866fc7ff8c09bcf44ecb',
   'En 2008, Orelsan passe en revue les modes et les habitudes qui ont changé depuis son adolescence. Changement paraît avant son premier album, Perdu d’avance.',
   1, TRUE),
  (40, 20, 'Basique', 2017,
   'https://i.scdn.co/image/ab67616d0000b2737e41808b163893160ccf414b',
   'Pour annoncer La fête est finie en 2017, Orelsan enchaîne les phrases courtes. Le refrain joue sur deux mots dont il inverse sans cesse l’ordre.',
   3, TRUE);

-- ---------------------------------------------------------------------
-- 5. Les pistes : un seul titre par disque (RG03)
--    duree_s = durée en secondes ; spotify_id = ce qui suit /track/
--    dans le lien Spotify (lecteur.js reconstruit le lecteur avec)
-- ---------------------------------------------------------------------
INSERT INTO piste (id, album_id, numero, titre, duree_s, spotify_id) VALUES
  -- Pop
  (1, 1, 1, 'Billie Jean', 294, '7J1uxwnxfQLu4APicE5Rnj'),
  (2, 2, 1, 'Human Nature', 246, '4cgjA7B4fJBHyB9Ya2bu0t'),
  (3, 3, 1, 'Go Easy', 192, '3SLoSFMLOb9jcMsdgyQnOJ'),
  (4, 4, 1, 'Hallucinate', 209, '4anGjxThuwRHSRBx2xJfC8'),
  (5, 5, 1, 'Gimme! Gimme! Gimme! (A Man After Midnight)', 289, '1DSfSCGnvhEP8XA2oKkcCq'),
  (6, 6, 1, 'Lovers (Live a Little Longer)', 210, '0mb5Q9w5GJKU7HClkEzHpy'),
  (7, 7, 1, 'Balance ton quoi', 189, '5Bfdf4PZrFboICChPAA7xZ'),
  (8, 8, 1, 'Amour, haine et danger', 199, '7oZpvrl0YW6Nfr2kNcIEkF'),
  (9, 9, 1, 'Blinding Lights', 202, '7D9QsVxG2HilpUEEZVEXaT'),
  (10, 10, 1, 'Rockin''', 233, '36YCdzT57us0LhDmCYtrNE'),
  -- Rock
  (11, 11, 1, 'Do I Wanna Know?', 272, '5FVd6KXrgO9B3JPmC8OPst'),
  (12, 12, 1, 'The Jeweller''s Hands', 344, '4PDPn7HosIycoXeoeibFc5'),
  (13, 13, 1, 'Un autre monde', 271, '572sqHuHPJvr7pU7HYZVaq'),
  (14, 14, 1, 'Hygiaphone', 175, '67k1hPuiaAKg2bDQr1hkR8'),
  (15, 15, 1, 'Come As You Are', 219, '4P5KoWXOxwuobLmHXLMobV'),
  (16, 16, 1, 'Dumb', 152, '5gRcv46AMTrosmTOqrOV3Q'),
  (17, 17, 1, 'Paint It Black', 202, '63T7DJ1AFDD6Bn8VzG6JE8'),
  (18, 18, 1, 'Driving Too Fast', 237, '6vIFKD5PjN3za4EiG2feOG'),
  (19, 19, 1, 'Another One Bites the Dust', 215, '02x5WpUkefFzA7CmJP4qEn'),
  (20, 20, 1, 'Say It''s Not True', 241, '6BvuRG3XMyUQShtHabR5ln'),
  -- Électro
  (21, 21, 1, 'One More Time', 320, '0DiWol3AO6WpXZgp0goxAV'),
  (22, 22, 1, 'Veridis Quo', 345, '2LD2gT7gwAurzdQDQtILds'),
  (23, 23, 1, 'D.A.N.C.E.', 242, '33yAEqzKXexYM3WlOYtTfQ'),
  (24, 24, 1, 'Genesis', 235, '4wSmqFg31t6LsQWtzYAJob'),
  (25, 25, 1, 'Block Rockin'' Beats', 314, '1tXFYtcGvUsMXmgs94Bxtu'),
  (26, 26, 1, 'Galvanize', 394, '29IxsvOCnAwQpt95Xymgkb'),
  (27, 27, 1, 'Sexy Boy', 298, '6INLpBxo9F5QMer04VXEnd'),
  (28, 28, 1, 'La Femme d''argent', 427, '6tEaLXZlN8b71vWV1SSsRf'),
  (29, 29, 1, 'Kiara', 230, '5ZI9ZXX5dLkpLqSEbrtalQ'),
  (30, 30, 1, 'Kerala', 238, '5DAjrJqXqYtgr67pVhmUeR'),
  -- Rap
  (31, 31, 1, 'Lose Yourself', 321, '2jvHb9SHJDi8Ugky7tUzUb'),
  (32, 32, 1, 'No Apologies', 259, '1WMNEgUbRMGOf4GkPYu1wf'),
  (33, 33, 1, 'HUMBLE.', 177, '7KXjTSCq5nL1LoYtL7XAwS'),
  (34, 34, 1, 'Sing About Me, I''m Dying of Thirst', 724, '3q2v8QaTnHLveAQzR6gvYm'),
  (35, 35, 1, 'N.Y. State of Mind', 294, '0trHOzAhNpGCsGBEu7dOJo'),
  (36, 36, 1, 'The World Is Yours', 291, '7G3lxTsMfSx4yarMkfgnTC'),
  (37, 37, 1, 'Ma Benz', 247, '61vUa5Xpm5Gtsk7ZAGPN5N'),
  (38, 38, 1, 'Laisse pas traîner ton fils', 238, '1G4h8b4UkDVhjFOdpmCyeI'),
  (39, 39, 1, 'Changement', 198, '5PSpW0BnfvDzzYcSxiPvwC'),
  (40, 40, 1, 'Basique', 164, '45T3Ee5uw32XI2X1VNsJqn');