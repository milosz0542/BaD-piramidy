# PIRAMIDY - Projekt Bazy Danych
Projekt strony został stworzony za pomocą konwencji MVC (Model-View-Controller). <br>
## Wykorzystane technologie:
* PHP
* MySQL
* HTML+CSS

## Konfiguracja i użycie
W celu konfiguracji należy zedytować plik ".env" podając IP, nazwę użytkownika, hasło i nazwę bazy danych. <br>
Później aplikacja powinna działać po wrzuceniu do "/var/www/html/" (lub ewentualnie za pomocą użycia pakietu Symfony)
```bash
symfony server:start --port=8000 --no-tls=0
```