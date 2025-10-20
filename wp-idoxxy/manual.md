# Instrukcja Obsługi Wtyczki WP Idoxxy

## 1. Wprowadzenie

Wtyczka WP Idoxxy integruje Twoją stronę WordPress z usługą trwałego nośnika Idoxxy.com. Głównym zadaniem wtyczki jest automatyczne i ręczne zarządzanie przynależnością użytkowników WordPressa do grup klientów zdefiniowanych w panelu Idoxxy.

Dzięki temu możesz zapewnić, że Twoi użytkownicy zostaną przypisani do odpowiednich grup, które mają dostęp do konkretnych dokumentów (np. regulaminów, umów) na trwałym nośniku.

## 2. Instalacja

1.  Umieść katalog `wp-idoxxy` w folderze `/wp-content/plugins/` na swoim serwerze.
2.  Przejdź do menu "Wtyczki" w panelu administracyjnym WordPressa.
3.  Znajdź "WP Idoxxy" na liście i kliknij "Włącz".

## 3. Konfiguracja

Po aktywacji wtyczki, przejdź do jej panelu konfiguracyjnego: **Ustawienia > WP Idoxxy**.

### Klucz API

*   **API Key:** To najważniejsze pole. Musisz wkleić tutaj swój klucz API wygenerowany w panelu Idoxxy.com. Bez poprawnego klucza żadna funkcja wtyczki nie będzie działać.

### Automatyczne Przypisywanie do Grup

Wtyczka potrafi automatycznie przypisywać nowych użytkowników (oraz klientów po złożeniu zamówienia w WooCommerce) do grup w Idoxxy. Logika działa w następujący sposób: wtyczka najpierw szuka mapowania na podstawie ścieżki, a jeśli go nie znajdzie, używa ustawień domyślnych.

#### A. Mapowanie na podstawie ścieżki (Metoda główna)

Ta funkcja pozwala przypisywać użytkowników do różnych grup w zależności od tego, gdzie (np. w jakim formularzu) się zarejestrowali.

1.  **Konfiguracja w WordPressie:**
    *   W ustawieniach wtyczki znajdź sekcję **"Path-Based Group Assignment"**.
    *   Możesz tutaj dynamicznie tworzyć reguły (mapowania) za pomocą przycisku **"Add Mapping"**.
    *   Każda reguła składa się z trzech elementów:
        *   **Path Key (Klucz ścieżki):** Unikalny identyfikator tekstowy, np. `newsletter` lub `rejestracja-premium`.
        *   **Lista grup:** Pole wielokrotnego wyboru, gdzie wskazujesz jedną lub więcej grup Idoxxy, do których ma trafić użytkownik rejestrujący się z danym kluczem.
        *   **Przycisk "Remove":** Pozwala usunąć daną regułę. Ze względów bezpieczeństwa, przed usunięciem pojawi się okno z prośbą o potwierdzenie.
    *   **Przykład:**
        *   Path Key: `newsletter`
        *   Grupy: "Subskrybenci Newslettera", "Zgody Marketingowe"

2.  **Modyfikacja formularza na stronie:**
    *   W formularzu rejestracyjnym, którego ma dotyczyć reguła, musisz dodać **dwa ukryte pola**:
        1.  Pole ze zdefiniowanym kluczem ścieżki (np. `newsletter`).
        2.  Pole z zabezpieczeniem "nonce" w celu weryfikacji i ochrony formularza.
    *   **Przykład (HTML z PHP):**
        ```html
        <input type="hidden" name="idoxxy_path" value="newsletter">
        <?php wp_nonce_field( 'idoxxy_form_registration', 'idoxxy_registration_nonce' ); ?>
        ```
    *   Gdy użytkownik zarejestruje się przez ten formularz, wtyczka zweryfikuje zabezpieczenie nonce, a następnie wykryje klucz "newsletter" i przypisze go do grup "Subskrybenci Newslettera" i "Zgody Marketingowe".

#### B. Domyślne przypisywanie (Fallback)

Jeśli proces rejestracji lub zamówienia nie zawierał pola `idoxxy_path` (lub zabezpieczenie nonce było nieprawidłowe), wtyczka użyje ustawień z sekcji **"Default Automatic Group Assignment"**.

*   **User Registration Groups (Fallback):** Wybierz tutaj grupy, do których trafią użytkownicy z każdego procesu rejestracji, który **nie pasuje** do żadnej z reguł mapowania.
*   **New Order Groups (Fallback):** Wybierz grupy dla klientów składających zamówienie w WooCommerce, jeśli w procesie zamówienia nie zdefiniowano klucza ścieżki.

## 4. Ręczne Zarządzanie Grupami

Wtyczka daje pełną kontrolę nad grupami Idoxxy z poziomu panelu WordPressa.

### A. Profil Użytkownika

Na stronie profilu każdego użytkownika (dostępnej z menu **Użytkownicy > Wszyscy użytkownicy**) znajdziesz nową sekcję **"Idoxxy Groups"**.

*   Możesz tu zobaczyć, do jakich grup w Idoxxy należy dany użytkownik.
*   Możesz również ręcznie zmienić jego przynależność, zaznaczając lub odznaczając grupy na liście i zapisując profil. Zmiany są natychmiast odzwierciedlane w Idoxxy.

### B. Lista Użytkowników

Na głównej liście użytkowników (`/wp-admin/users.php`) dodano dwie funkcje:

1.  **Nowa kolumna "Grupy Idoxxy":**
    *   Wyświetla nazwy grup Idoxxy, do których należy użytkownik.
    *   **Ważne:** Dane w tej kolumnie są objęte **godzinną pamięcią podręczną** w celu zapewnienia wydajności. Oznacza to, że zmiany wykonane bezpośrednio w panelu Idoxxy.com pojawią się tutaj z opóźnieniem do 1 godziny. Zmiany wykonane z poziomu WordPressa (na profilu użytkownika lub przez masowe akcje) odświeżają te dane natychmiast.

2.  **Masowe akcje:**
    *   Na liście "Masowe działania" (nad tabelą użytkowników) znajdziesz listę wszystkich swoich grup z Idoxxy.
    *   Możesz zaznaczyć checkboxem kilku użytkowników, wybrać z listy akcję (np. "Add to group: Klienci Premium"), a następnie kliknąć "Zastosuj". Wszyscy zaznaczeni użytkownicy zostaną dodani do wybranej grupy w Idoxxy.

## 5. Rozwiązywanie Problemów

Jeśli wtyczka nie działa zgodnie z oczekiwaniami, najczęstszą przyczyną jest problem z komunikacją z API.

1.  **Sprawdź Klucz API:** Upewnij się, że klucz w ustawieniach jest poprawny i aktywny.
2.  **Włącz logowanie:** Aby zdiagnozować problem, możesz włączyć tryb debugowania w WordPressie.
    *   Otwórz plik `wp-config.php` w głównym katalogu WordPressa.
    *   Znajdź linię `define( 'WP_DEBUG', false );` i zmień ją na `true`.
    *   Dodaj pod nią nową linię: `define( 'WP_DEBUG_LOG', true );`
    *   Wykonaj akcję, która nie działa (np. zarejestruj nowego użytkownika).
    *   W folderze `/wp-content/` na serwerze powinien pojawić się plik `debug.log`. Znajdziesz w nim szczegółowe zapisy komunikacji wtyczki z API Idoxxy, które pomogą zidentyfikować błąd.
    *   **Pamiętaj, aby po zakończeniu diagnostyki z powrotem ustawić `WP_DEBUG` na `false`!**
