<?php

/**
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * 
 * @author Marina Vladi <deldadam@gmail.com>
 * @author DelD <deldadam@gmail.com>
 * @author Szíjártó Levente Pál <szijartoleventepal@gmail.com>
 */
$lang['checkupdate']           = 'Frissítések keresése szabályos időközönként';
$lang['only_admins']           = 'Az indexmenü szintaxisa csak adminisztrátorok számára legyen elérhető.<br />Megjegyzés: ha egy indexmenüt tartalmazó oldalt nem adminisztrátor módosít, akkor a menü az oldalról törlődik.';
$lang['aclcache']              = 'Indexmenü-gyorsítótár optimalizálása hozzáférés-vezérlési listához (csak root-igényű névterekhez működik).<br />A kiválasztott módszer csak az indexmenü menüpontjainak megjelenítésére van hatással, nem pedig az oldalak engedélyezésére.<ul><li>Nincs (none): Alapértelmezett. Ez a leggyorsabb módszer, nem hoz létre további gyorsítófájlokat, de tiltott menüpontok jelenhetnek meg arra jogosulatlan felhasználóknak, vagy fordítva. Akkor javasolt használni, ha az oldalak hozzáférése nincs tiltva hozzáférés-vezérlési listával, vagy érdektelen, hogy a menü miként jelenik meg.<li>Felhasználói (user): Felhasználói bejelentkezés alapján. Lassabb módszer, és sok gyorsítófájlt hoz létre, de mindig helyesen rejti el a tiltott oldalakat. Akkor javasolt használni, ha az oldalak hozzáférése felhasználói bejelentkezésen alapul.<li>Csoport (groups): Csoporttagságonként. Jó kompromisszum a két előző módszer között, de abban az esetben, ha az olvasási jogosultság egy olyan felhasználótól van megtagadva, aki egy olvasási joggal rendelkező tagcsoporthoz tartozik, akkor a mégis látni fogja a menüelemet. Akkor javasolt használni, ha a teljes wiki hozzáférés-vezérlési beállítása csoporttagságon alapul.</ul>';
$lang['headpage']              = 'Bevezetőlapi módszer: az oldal, amelyről egy névtér címe és hivatkozása kerül kinyerésre.<br />Bármely következő érték lehet:<ul><li>az általános kezdőoldal<li>oldal névtér nevével és ami benne van<li>oldal névtér nevével, és ami azonos szinten van<li>tetszőleges oldalnév<li>vesszővel elválasztott oldalnevek listája</ul>';
$lang['hide_headpage']         = 'Bevezetőoldalak elrejtése';
$lang['page_index']            = 'Az oldal, amely felváltja a DokuWiki főindexét. Tartalmaznia kell az indexmenü kódját. Ha már van olyan oldalmenü, amely a navbar lehetőséget használja, akkor az <code>id#véletlenszám</code> kódot kell használni. Javaslat: <code>{{indexmenu>..|js navbar nocookie id#véletlenszám}}</code>.';
$lang['empty_msg']             = 'Megjelenítendő üzenet, ha a menüfa üres. HTML-kód helyett DokuWiki-szintaxis használandó. A <code>{{ns}}</code> változó a kívánt névtér rövidítése.';
$lang['skip_index']            = 'Kihagyni kívánt névterek ID-je (azonosítója). Reguláris kifejezés használandó. Példa: <code>/(oldalmenu|privat:nevterem)/</code>.';
$lang['skip_file']             = 'Kihagyni kívánt oldalak ID-je (azonosítója). Reguláris kifejezés használandó. Példa: <code>/(start$|^nyilvanos:ujstart$)/</code>.';
$lang['show_sort']             = 'Indexmenü rendezőszámának megjelenítése adminisztrátoroknak az oldal tetején megjegyzésként';
$lang['themes_url']            = 'A letöltendő JavaScript-témák webcíme.';
$lang['be_repo']               = 'Témák letöltésének engedélyezése mások számára az oldalról.';
$lang['defaultoptions']        = 'Az \'indexmenu\' beállításainak listája, szóközzel elválasztva. Ezek a beállítások alapértelmezés szerint minden indexmenu-elemre végrehajtódnak, és nem visszavonhatók a bővítmény parancsaival.';
