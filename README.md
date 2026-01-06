# Rejestr Użytkowników w Firmie XYZ

Aplikacja webowa do zarządzania użytkownikami i godzinami pracy w firmie XYZ.

## Technologie

- **PHP 8.x**
- **Laravel 11.x**
- **HTML5**
- **CSS3**
- **MariaDB/MySQL**

## Funkcjonalności

### System użytkowników
- ✅ Trzy poziomy uprawnień: **Administrator**, **Manager**, **Pracownik**
- ✅ System rejestracji i logowania z szyfrowaniem hasła (bcrypt)
- ✅ Różne strony dashboardów w zależności od poziomu uprawnień
- ✅ Walidacja danych w formularzach

### Panel administracyjny (CRUD użytkowników)
- ✅ Dodawanie nowych użytkowników
- ✅ Edycja danych użytkownika
- ✅ Usuwanie użytkowników
- ✅ Wyświetlanie wszystkich użytkowników
- ✅ Wyświetlanie szczegółów pojedynczego użytkownika

### System godzin pracy
- ✅ Dodawanie godzin przepracowanych przez pracownika (przez przełożonego/managera)
- ✅ Historia przepracowanych dni w miesiącu z sumą godzin
- ✅ Raport miesięczny godzin pracy
- ✅ System komentarzy do wpisów godzin pracy (dla wszystkich ról)

### Wzorzec MVC
- ✅ Pełna implementacja wzorca MVC (Laravel)
- ✅ Kontrolery: AuthController, UserController, WorkHourController, CommentController, DashboardController
- ✅ Modele: User, WorkHour, Comment
- ✅ Widoki: Blade templates

## Instalacja

### 1. Wymagania
- PHP >= 8.1
- Composer
- MariaDB/MySQL
- Node.js & NPM (opcjonalnie)

### 2. Konfiguracja bazy danych

Utwórz bazę danych w MariaDB/MySQL:
```sql
CREATE DATABASE firma_xyz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Konfiguracja aplikacji

1. Skopiuj plik `.env.example` do `.env`:
```bash
cp .env.example .env
```

2. Edytuj plik `.env` i ustaw dane do bazy danych:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=firma_xyz
DB_USERNAME=twoj_login
DB_PASSWORD=twoje_haslo
```

3. Wygeneruj klucz aplikacji:
```bash
php artisan key:generate
```

### 4. Instalacja zależności

```bash
composer install
```

### 5. Migracja bazy danych

```bash
php artisan migrate
```

### 6. Zasilenie bazy danych przykładowymi danymi

```bash
php artisan db:seed
```

To utworzy przykładowych użytkowników:
- **Admin**: admin@firmaxyz.pl / admin123
- **Manager**: manager@firmaxyz.pl / manager123
- **Pracownik**: anna.nowak@firmaxyz.pl / employee123

### 7. Uruchomienie aplikacji

```bash
php artisan serve
```

Aplikacja będzie dostępna pod adresem: `http://localhost:8000`

## Struktura ról i uprawnień

### Administrator
- Pełny dostęp do systemu
- Zarządzanie użytkownikami (CRUD)
- Zarządzanie godzinami pracy
- Wyświetlanie statystyk i raportów
- Dashboard z podsumowaniem

### Manager/Przełożony
- Dodawanie godzin pracy dla pracowników
- Przeglądanie godzin pracy wszystkich pracowników
- Generowanie raportów miesięcznych
- Dodawanie komentarzy do wpisów

### Pracownik
- Przeglądanie własnych godzin pracy
- Wyświetlanie historii przepracowanych dni
- Dodawanie komentarzy do własnych wpisów
- Dashboard z własnymi statystykami

## Baza danych

### Tabele
1. **users** - użytkownicy systemu
   - id, name, email, password, role, phone, position, is_active, timestamps

2. **work_hours** - godziny pracy
   - id, user_id, added_by, work_date, hours, description, status, timestamps

3. **comments** - komentarze do wpisów godzin
   - id, work_hour_id, user_id, comment, timestamps

## Walidacja

System zawiera pełną walidację danych:
- Wymagane pola są sprawdzane
- Email musi być unikalny i poprawny
- Hasło musi mieć minimum 8 znaków
- Godziny pracy: od 0.5 do 24 godzin
- Rola: tylko dozwolone wartości (admin, manager, employee)

## Bezpieczeństwo

- ✅ Hasła są szyfrowane za pomocą bcrypt
- ✅ Middleware do sprawdzania uprawnień
- ✅ CSRF protection
- ✅ Autoryzacja dostępu do zasobów
- ✅ Session management

## Autor

Projekt stworzony jako aplikacja do zarządzania rejestrem użytkowników i godzinami pracy w firmie XYZ.

## Licencja

Open-source
