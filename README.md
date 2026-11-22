Les règles du projet : 
    - Nom des variables : 
        - snake_case
        - anglais
        - 3 mots maximum
    - Le contenu du site sera entièrement en anglais !!!!
    
    - Database : ProjetPHP
    Le fichier sql est dans le dossier "database". Je crois qu'il faut l'importer depuis l'interface PHPmyAdmin pour avoir accès à la base de données et l'exporter et remplacer le fichier sql avant de commit si des changements y sont effectués.
        - user : 
            - email (primary key)
            - avatar (chemin d'image)
            - firstname
            - lastname
            - birth_date
            - password (sécurisé)
            - id_address (foreign key)
        - address :
            - id_address (primary key)
            - zipcode
            - city
            - street

Le fichier config.php créer une constante à utiliser partout pour uniformiser les chemins entre les fichiers

email admin : administrator@database.com
mdp admin : Jongleur765!