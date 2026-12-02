# Blog – mm24blog paigaldusjuhend

Laraveliga loodud blogi, mis sisaldab postitusi, pilte, kommentaaride kuvamist, kategooriaid, kasutajate jälgimist, meeldimisi ja autentimist.

## 1. Vajalikud programmid (Windows)

Paigalda Git, Visual Studio Code, PHP, Composer ja Bun. Kasuta PHP versiooni 8.5, mis sobib projekti sõltuvustega.

Ava PowerShell ja käivita:

```powershell
winget install --id Git.Git --exact
winget install --id Microsoft.VisualStudioCode --exact
winget install --id PHP.PHP.8.5 --exact
```

- Composer: https://getcomposer.org/download/ (Windowsi paigaldaja Composer-Setup.exe).
- Bun: https://bun.sh/docs/installation

Buni paigaldamine PowerShellis ametliku paigalduskäsuga:

```powershell
irm https://bun.sh/install.ps1 | iex
```

Pärast paigaldamist sulge terminal ja ava uus. Kontrolli versioone:

```powershell
git --version
php -v
composer --version
bun --version
```

## 2. PHP seadistamine

Kontrolli, millist php.ini faili PHP kasutab:

```powershell
php --ini
php -m
```

Vajaduse korral ava aktiivne php.ini fail ja eemalda vajalikelt extension-ridadelt alguses olev semikoolon. SQLite'i ja Composeri jaoks kontrolli eelkõige järgmisi laiendusi:

```ini
extension_dir = "ext"
extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

Kontrolli ka, et DOM, XML ja PDO oleksid saadaval. Kui php.ini puudub, kasuta PHP paigalduskaustas olevat php.ini-development faili näidisena. Ära lisa dubleerivaid extension-ridu.

```powershell
php -m
```

Kui Windows blokeerib php.exe või php_openssl.dll käivitamist, uuenda PHP-d ametlikust allikast. Ära lülita turvakaitset välja ega keela Composeri TLS-kontrolli.

```powershell
winget upgrade --id PHP.PHP.8.5 --exact
```

## 3. Projekti kloonimine

Ava terminal kaustas, kuhu soovid projekti salvestada:

```powershell
git clone https://github.com/aleksandramitjusova/blog.git
cd blog
code .
```

VS Code'is ava Terminal > New Terminal. Kõik järgmised käsud käivita projekti juurkaustas.

## 4. Sõltuvuste paigaldamine

PHP sõltuvused:

```powershell
composer install
```

JavaScripti ja CSS-i sõltuvused (Vite, Tailwind CSS, DaisyUI):

```powershell
bun install
```

## 5. Keskkonna seadistamine

Loo .env fail näidisfailist ja genereeri rakenduse võti:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Kontrolli .env failis järgmisi väärtusi:

```dotenv
APP_NAME=Blog
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
```

.env fail sisaldab kohalikke seadistusi ja seda ei tohi GitHubi üles laadida.

## 6. Andmebaasi loomine

Loo SQLite'i andmebaasifail juhul, kui seda veel pole:

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}
php artisan migrate
```

Soovi korral lisa näidiskategooriad:

```powershell
php artisan db:seed --class=CategorySeeder
```

Registreeri endale kasutaja blogi registreerimislehel. Näidisandmed pole rakenduse käivitamiseks kohustuslikud.

## 7. Piltide ja kasutajaliidese seadistamine

Loo avalik link üleslaaditud piltidele ning kompileeri CSS ja JavaScript:

```powershell
php artisan storage:link
bun run build
```

## 8. Projekti käivitamine

```powershell
php artisan serve
```

Ava brauseris http://localhost:8000.

Serveri peatamiseks vajuta terminalis Ctrl+C.

Arendamise ajal võib eraldi terminalis käivitada Vite'i:

```powershell
bun run dev
```

Projekti Composeris on olemas ka arenduskäsk:

```powershell
composer run dev
```

## 9. Kontrollimine

- Avaleht: http://localhost:8000
- Registreerimine: http://localhost:8000/register
- Sisselogimine: http://localhost:8000/login
- Oma postituste haldus: http://localhost:8000/admin/posts
- Postituste API: http://localhost:8000/api/posts

Automaattestide käivitamine:

```powershell
php artisan test
```

## 10. Olemasoleva projekti uuendamine

Tee enne andmebaasi muudatusi varukoopia. Ära kirjuta olemasolevat .env faili üle ega genereeri uut APP_KEY väärtust.

```powershell
git pull origin main
composer install
bun install
php artisan migrate
bun run build
```

Ära kasuta olemasolevate andmete säilitamisel käsku `php artisan migrate:fresh`, sest see kustutab andmebaasi tabelid.

## Levinumad probleemid

- **PHP ei käivitu:** kontrolli `where.exe php` ja `php -v`.
- **Could not find driver:** kontrolli pdo_sqlite laiendust.
- **No application encryption key:** käivita uuel paigaldusel `php artisan key:generate`.
- **Vite manifest not found:** käivita `bun install` ja `bun run build`.
- **Pordil 8000 töötab teine server:** peata teine server või käivita `php artisan serve --port=8001`.
- **Seadistuse muudatused ei kajastu:** käivita `php artisan config:clear`.

## 11. Vaikimisi arendaja kasutaja ja näidisandmed

Soovi korral loo kohalik testkasutaja. Genereeri parooliräsi Tinkeris:

```powershell
php artisan tinker
```

```php
Hash::make('SIIN-SINU-KOHALIK-TESTPAROOL')
exit
```

Asenda näidisparool enda unikaalse kohaliku testparooliga. Tinker võib käsud ajalukku salvestada, seega ära kasuta päris konto parooli. Kopeeri saadud räsi kohalikku .env faili ühekordsete jutumärkide vahele:

```dotenv
DEFAULT_USER_NAME="Test User"
DEFAULT_USER_EMAIL=test@example.test
DEFAULT_USER_PASSWORD_HASH='$2y$...'
```

Asenda kogu näidisräsi tegeliku räsiga. Tühja räsi korral vaikimisi kasutajat ei looda. Kui sama e-postiga kasutaja on juba olemas, seeder tema parooli ei muuda.

```powershell
php artisan db:seed --class=UserSeeder
```

Täieliku näidisandmestiku jaoks kasuta tühja kohalikku andmebaasi:

```powershell
php artisan migrate --seed
```

Täielik seeder lisab palju näidispostitusi ja teisi andmeid; ära käivita seda korduvalt päris andmetega andmebaasis. Kui kasutad Buni asemel npm-i, kasuta järjepidevalt `npm install` ning `npm run build` (arendamisel `npm run dev`).

## 12. Autentimise kontroll

- Ava /forgot-password, sisesta kohaliku testkasutaja e-post ja leia taastamislink failist storage/logs/laravel.log. MAIL_MAILER=log korral päris kirja ei saadeta.
- Ava /secure: külaline suunatakse sisselogimisele, sisseloginud kasutajalt küsitakse vajaduse korral parooli kinnitamist.
- Ava /profile ja kontrolli nime, e-posti ning parooli muutmist. Konto kustutamist testi üksnes ajutise testkontoga.
- Ava /dashboard: kinnitamata e-postiga kasutaja suunatakse kinnitamise lehele.
- Ava /admin/posts kahe erineva kasutajaga ning kontrolli, et kumbki näeb ainult enda postitusi.
