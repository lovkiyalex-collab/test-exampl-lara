## Docker    
    ## docker compose up -d
    ./local.sh start 
    ## docker compose down
    ./local.sh stop
    ## docker compose restart
    ./local.sh restart
    ## shh
    ./local.sh ssh
## Installation
	 composer install   
     php artisan migrate
     php artisan db:seed
## Configuration
    .env.example - copy to .env
## Usage
    POST /api/company
        request
        {
            "name": "ТОВ Українська енергетична біржа 4455",
            "edrpou": "3705783946",
            "address": " 01001, Україна, м. Київ, вул. Хрещатик, 44"
        }
        response
        {
            "status": "updated",
            "company_id": 2,
            "version": 5
        }
    GET /api/companies/{id}
    response
    {
        "id": 1,
        "name": "....",
        "edrpou": "3705783944",
        "address": "...........",
        "created_at": "2026-03-27T07:26:02.000000Z",
        "updated_at": "2026-03-27T07:26:02.000000Z"
    }
    GET /api/companies/{edrpou}/versions
    response
    [
    {
        "id": 1,
        "company_id": 1,
        "version": 1,
        "data":"{\"name\":\"\Т\О\В \У\к\р\а\ї\н\с\ь\к\а \е\н\е\р\г\е\т\и\ч\н\а \б\і\р\ж\а\",\"edrpou\":\"3705783946\",\"address\":\"01001, \У\к\р\а\ї\н\а, \м. \К\и\ї\в, \в\у\л. \Х\р\е\щ\а\т\и\к, 44\"}",
        "created_at": "2026-03-27T07:26:02.000000Z",
        "updated_at": "2026-03-27T07:26:02.000000Z"
    },
    {
        "id": 2,
        "company_id": 1,
        "version": 2,
        "data":"{\"name\":\"\Т\О\В \У\к\р\а\ї\н\с\ь\к\а \е\н\е\р\г\е\т\и\ч\н\а \б\і\р\ж\а 44\",\"edrpou\":\"3705783946\",\"address\":\"01001, \У\к\р\а\ї\н\а, \м. \К\и\ї\в, \в\у\л. \Х\р\е\щ\а\т\и\к, 44\"}",
        "created_at": "2026-03-27T07:26:02.000000Z",
        "updated_at": "2026-03-27T07:26:02.000000Z"
    },
    {
        "id": 3,
        "company_id": 1,
        "version": 3,
        "data":"{\"name\":\"\Т\О\В \У\к\р\а\ї\н\с\ь\к\а \е\н\е\р\г\е\т\и\ч\н\а \б\і\р\ж\а 4455\",\"edrpou\":\"3705783946\",\"address\":\"01001, \У\к\р\а\ї\н\а, \м. \К\и\ї\в, \в\у\л. \Х\р\е\щ\а\т\и\к, 44\"}",
        "created_at": "2026-03-27T07:26:02.000000Z",
        "updated_at": "2026-03-27T07:26:02.000000Z"
    }
]