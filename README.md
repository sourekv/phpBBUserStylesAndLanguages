# phpBBUserStylesAndLanguages

[English](#english) | [Česky](#česky)

## English

A phpBB 3.3 and 4.0 extension that adds a read-only page to the Administration Control Panel: **Users and Groups, User styles and languages**. It lists every user with the style and language they have selected and the date of their last visit. The list can be filtered by style and language, sorted, and a click on a name opens the user's preferences. Guests and bots are not listed. The extension does not change any user data.

![The page in the Administration Control Panel, names hidden](screenshots/acp_list_en.png)

Requirements: phpBB 3.3 or 4.0, PHP 7.1.3 or newer. phpBB 4.0 is still in alpha; the extension was tested on 4.0.0-a2.

Installation: copy the files to `ext/sourekv/userstylesandlanguages/` and enable the extension under Customise, Manage extensions. The page requires the permission to manage users.

Version check: the board downloads `version.json` from this repository on GitHub to tell whether a newer version exists. No data about the board or its users is sent with the request.

## Česky

Doplněk pro phpBB 3.3 a 4.0, který do administrace přidá stránku jen pro čtení: **Uživatelé a skupiny, Styly a jazyky uživatelů**. Vypíše uživatele se stylem a jazykem, které mají nastavené, a datem poslední návštěvy. Seznam jde filtrovat podle stylu a jazyka a řadit, kliknutí na jméno otevře nastavení uživatele. Hosté a roboti se nezobrazují. Doplněk žádné údaje uživatelů nemění.

![Stránka v administraci se zakrytými jmény](screenshots/acp_list_cs.png)

Požadavky: phpBB 3.3 nebo 4.0, PHP 7.1.3 nebo novější. phpBB 4.0 je zatím alfa; doplněk byl ověřen na 4.0.0-a2.

Instalace: soubory nahrajte do `ext/sourekv/userstylesandlanguages/` a doplněk povolte v sekci Přizpůsobení, Správa rozšíření. Stránka vyžaduje oprávnění spravovat uživatele.

Kontrola verzí: fórum si z tohoto repozitáře na GitHubu stáhne soubor `version.json`, aby zjistilo, jestli je novější verze. S požadavkem se neposílají žádné údaje o fóru ani uživatelích.

## License

GPL-2.0-only, see [license.txt](license.txt).

## AI Disclosure

Tento projekt vznikl s pomocí Claude Code (Anthropic).

This project was created with the help of Claude Code (Anthropic).
