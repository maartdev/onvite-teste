<!-- Explica as decisões técnicas tomadas e por que foram tomadas -->

# Arquitetura do sistema — E-commerce Onvit-e

## Visão geral 
Aplicação web fundamentada por PHP no Back-End. Na parte visual, o sistema consta com a linguagem JavaScript no Front-End.

## Padrão arquitetural
Presença de MVC (Model-View-Controller)

## Tecnologias

### Stack Principal
| Tecnologia | Função | Motivo da escolha |
|---|---|---|
|   **PHP**   | Back-End | Linguagem prática, sendo uma linguagem amplamente utilizada em aplicações web|
| **PostgreSQL** | DataBase | SGBD Relacional com dados estruturados |
| **JavaScript** | Front-End | Foi escolhido por permitir criar interfaces dinâmicas e interativas, atualizando elementos da página sem precisar recarregá-la.|



## Estrutura de pastas
```
Onvit-e/
├── docs/
│   ├── requisitos.md
│   ├── arquitetura.md
│   └── banco.md
│
├── backend/
│   ├── src/
│   │   ├── Controllers/
│   │   ├── Services/
│   │   └── Repositories/
│   │   └── Models/
│   │   └── Middlewares/
│   │   └── Config/
│   │   
│   └── public/
│       └── index.php
│       
├── frontend/
│   └── [...]
│
├── .env
├── .gitignore
└── README.md
```

## Decisões técnicas
[...]