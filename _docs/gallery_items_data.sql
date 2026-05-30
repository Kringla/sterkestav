-- gallery_items – populer med eksisterende bilder
-- Kjør i phpMyAdmin mot database: sterkestav (lokalt) og rlzrgpsx_sterkestav (produksjon)
-- Charset: utf8mb4

SET NAMES utf8mb4;

-- rarities / nansen (1 bilde)
INSERT INTO gallery_items (page, grid, file, caption, sort_order) VALUES
('rarities','nansen','idrettens-idrett.jpg','Idrettens idrett – avisutklipp',1);

-- photos-videos / honorary (8 bilder)
INSERT INTO gallery_items (page, grid, file, caption, sort_order) VALUES
('photos-videos','honorary','AdmF1980-Annan-Knudsen.jpg','Annan',1),
('photos-videos','honorary','RagnarWiik2001.jpg','Ragnar',2),
('photos-videos','honorary','Adm2003-012.jpg','Lars',3),
('photos-videos','honorary','SkiF2004-PresidentRet-scaled.jpg','Erik',4),
('photos-videos','honorary','SkiF2004-Presiden-Alex-scaled.jpg','Alex',5),
('photos-videos','honorary','TrePresidenter.jpg','Erik, Alex og Lars',6),
('photos-videos','honorary','SkiF2014-089-scaled.jpg','Odd Christian',7),
('photos-videos','honorary','SkiF2009-12-scaled.jpg','Per Christian',8);

-- photos-videos / admiral (6 bilder)
INSERT INTO gallery_items (page, grid, file, caption, sort_order) VALUES
('photos-videos','admiral','Adm2003-011.jpg','Robert lytter',1),
('photos-videos','admiral','Adm2003-Elisabeth-og-Gerhard.jpg','Gerhard m/datter Elisabeth',2),
('photos-videos','admiral','Adm2003-009.jpg','Jon taler',3),
('photos-videos','admiral','Adm2003-003.jpg','Kandidat og fadder',4),
('photos-videos','admiral','Adm2000-Fra-middag-skistua.jpg','Middag',5),
('photos-videos','admiral','SkiF2010-14-scaled.jpg','Mobilstaven er alltid med',6);

-- photos-videos / festivals (20 bilder)
INSERT INTO gallery_items (page, grid, file, caption, sort_order) VALUES
('photos-videos','festivals','SkiF2014-069-scaled.jpg','Rennleder gjør klar',1),
('photos-videos','festivals','SkiF2014-071-scaled.jpg','Flagget vaier',2),
('photos-videos','festivals','SkiF2014-135-scaled.jpg','',3),
('photos-videos','festivals','SkiF2014-090-scaled.jpg','Rolf Nyhus',4),
('photos-videos','festivals','SkiF2014-089-scaled.jpg','Odd Christian',5),
('photos-videos','festivals','SkiF2014-085-scaled.jpg','Klare for renn',6),
('photos-videos','festivals','SkiF2012-30-scaled.jpg','Per i svevet',7),
('photos-videos','festivals','SkiF2004-HanHopperHoyest.jpg','Han Hopper Høyest',8),
('photos-videos','festivals','SkiF2004-ErikISvevet.jpg','',9),
('photos-videos','festivals','SkiF2004-Sherry-scaled.jpg','',10),
('photos-videos','festivals','SkiF2009-14-scaled.jpg','',11),
('photos-videos','festivals','SkiF2009-19-scaled.jpg','',12),
('photos-videos','festivals','SkiF2010-17-scaled.jpg','',13),
('photos-videos','festivals','SkiF2009-8-scaled.jpg','',14),
('photos-videos','festivals','SkiF2020-scaled.jpg','',15),
('photos-videos','festivals','SkiF2001-Oppvask.jpg','',16),
('photos-videos','festivals','SkiF2001-Fra-Peisestua.jpg','',17),
('photos-videos','festivals','SkiF2001-Fra-middag.jpg','',18),
('photos-videos','festivals','SkiF2001-Alex-i-god-driv-med-flasker.jpg','',19),
('photos-videos','festivals','SkiF2000-Klare-lopere-skistua.jpg','Klare for renn ved Skistua',20);

-- scrapbook / clippings (12 bilder)
-- NB: filen heter 'staverkollen.jpg' (lowercase) på disk
INSERT INTO gallery_items (page, grid, file, caption, sort_order) VALUES
('scrapbook','clippings','HHH.jpg','HHH',1),
('scrapbook','clippings','Peisestuen3-2.jpg','',2),
('scrapbook','clippings','Holmenkollbakken1905-1.jpg','Holmenkollbakken 1905',3),
('scrapbook','clippings','staverkollen.jpg','Staver i Kollen – postkort',4),
('scrapbook','clippings','HolmenkollenOversikt1.jpg','Holmenkollen Oversikt',5),
('scrapbook','clippings','Staven-20-ar-Menu-2.jpg','Staven 20 år Meny',6),
('scrapbook','clippings','Staven-resultatutklipp-Tarn-31-2.jpg','Hoppresultat Tårnbakken 1931',7),
('scrapbook','clippings','Staven-Referat-2.jpg','Staven Referat',8),
('scrapbook','clippings','Staven-20-ar-I-2.jpg','',9),
('scrapbook','clippings','Staven-ref-skifest-NHST-060333.jpg','Staven ref skifest NHST 060333',10),
('scrapbook','clippings','Alle-tatt-i-doping.jpg','VG – Alle tatt i doping',11),
('scrapbook','clippings','Pokal-SS-pa-Skimuseet.jpg','Pokal SS på Skimuseet',12);

-- scrapbook / letters (7 bilder)
INSERT INTO gallery_items (page, grid, file, caption, sort_order) VALUES
('scrapbook','letters','OLtakk1-1.jpg','',1),
('scrapbook','letters','OLtakk2-1.jpg','',2),
('scrapbook','letters','OLtakk3-1.jpg','',3),
('scrapbook','letters','Stavens-plass-pa-Frstr.jpg','',4),
('scrapbook','letters','Stavens-plass-pa-Frstr-ref.jpg','',5),
('scrapbook','letters','Losoldermannens-aerespremie-1.jpg','',6),
('scrapbook','letters','Brev-fra-ordforeren-1-scaled.jpg','',7);

-- scrapbook / speeches (10 bilder)
INSERT INTO gallery_items (page, grid, file, caption, sort_order) VALUES
('scrapbook','speeches','Kai-tale-1-1.jpg','',1),
('scrapbook','speeches','Kai-tale-2-1.jpg','',2),
('scrapbook','speeches','Kai-tale-3-1.jpg','',3),
('scrapbook','speeches','Kai-tale-4-1.jpg','',4),
('scrapbook','speeches','Kai-tale-5-1.jpg','',5),
('scrapbook','speeches','Poem-Strong-Skipole.jpg','',6),
('scrapbook','speeches','Takketale-fra-Annan-75-ar.jpg','',7),
('scrapbook','speeches','Staven-vise-til-Jokkum-2.jpg','',8),
('scrapbook','speeches','Stavens-kvinner-2-scaled.jpg','',9),
('scrapbook','speeches','IMG_20210926_0001-scaled.jpg','',10);
