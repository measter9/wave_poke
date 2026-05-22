# PokeApi Info 

Projekt pozwala na przeglądanie pokemonów dostępnych w PokeApi za pomocą protokołu Http i udostępnionych enpointów.

Aplikacja pozwala na:
- banowanie pokemonów (uniemożliwienie wyświetlenia o nich informacji)
- autoryzacja użytkownika poprzez X-SUPER-SECRET-KEY
- pobieranie informacji z zewnętrzego PokeAPi
- dodawanie własnych pokemonów

## Uruchomienie 

1. Instalacja zależności 

    `composer install`
2. Konfiguracja środowiska

    ```
    cp .env.example .env
    php artisan key:generate 
    ```

3. Przeprowadzenie migracji 

    `php artisan migrate`
4. Uruchomienie serwera

    `php artisana serve`

## Dostępne Endpointy

### BannedController
`GET: api/baned` pokazuje wszystkie zbanowanie pokemony

`POST: api/banned` dodanie nowego zbanowanego pokemona ` {
    "pokemon_id": 1
}` gdy banujemy po id lub ` { "pokemon_name":  "bulbasaur"}` gdy po nazwie

`DELETE: api/banned/{pokemon_id}` usuwanie pokemona z listy zbanowanych `pokemon_id` to id (order) pokemona z PokeAPi

### CustomController

`GET:  api/custom` lista wszystkich pokemonów stworzonych lokalnie

`POST:      api/custom` dodawnie nowego lokalnego pokemona ``[
'name' => 'required',
'type' => 'required',
]; ``

`GET:  api/custom/{pokemon_id}` wyszukiwanie pokemona po lokalnym id

`DELETE:    api/custom/{pokemon_id}` usuwanie pokemona po lokalnym id

### InfoController

`POST:      api/info` wyszukiwanie informacji o pokemonach (lokalne pokemony oznaczone są polem `isCustom: True`)

    [
     'pokemon_names' => ['array','min:1','required_without:pokemon_ids'],
     'pokemon_names.*' => ['string','required'],
     'pokemon_ids' => ['array','min:1','required_without:pokemon_names'],
     'pokemon_ids.*' => ['string','required'],
    ] 
wyszukujemy po nazwach lub id z PokeApi









