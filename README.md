# 🗳️ Simple Voting System

### Módulo customizado Drupal 10 – Sistema de Votação Simples

---

## 📋 Descrição

O **Simple Voting System** é um módulo customizado para **Drupal 10**, desenvolvido com foco em boas práticas de arquitetura e separação de responsabilidades.
Ele permite criar perguntas com múltiplas opções de resposta, registrar votos únicos por usuário e expor uma **API REST externa** para interação com aplicações de terceiros.

---

## ⚙️ Funcionalidades

* ✅ Cadastro de perguntas e respostas via interface administrativa.
* ✅ Controle de exibição dos resultados (mostrar ou ocultar após o voto).
* ✅ Restrição de voto único por usuário em cada pergunta.
* ✅ Desativação global de votações, quando necessário.
* ✅ API REST externa com endpoints para listagem, votação e resultados.
* ✅ Organização em camadas (Controller / Service / Entity / ListBuilder).
* ✅ Preparado para alto volume de requisições simultâneas.

---

## 🧰 Requisitos Técnicos

* **Drupal** 10.x
* **PHP** 8.1+
* **MySQL** 5.7+
* **Lando** (para ambiente Docker local)

---

## 🚀 Instalação com Lando

1️⃣ **Clone o projeto e suba o ambiente:**

```bash
git clone https://github.com/gerlisson/drupal-voting-test.git
cd drupal-voting-test
lando start
```

2️⃣ **Importe o banco de dados incluso:**
O arquivo `dump.sql` já está disponível no repositório.
Após o ambiente subir, importe-o executando:

```bash
lando db-import dump.sql
```

3️⃣ **Acesse o site:**

```
http://drupal-voting-test.lndo.site
```

Usuário administrativo:

* **Login:** admin
* **Senha:** admin

4️⃣ **Limpe o cache:**

```bash
lando drush cr
```

---

## 🧪 Testes via API (Aplicação Externa)

**Collection Postman:**
Importe o arquivo `SimpleVotingSystem.postman_collection.json` incluso na raiz do projeto.

| Método | Endpoint                 | Descrição                                   |
| ------ | ------------------------ | ------------------------------------------- |
| `GET`  | `/api/v1/questions`      | Lista todas as perguntas ativas             |
| `GET`  | `/api/v1/questions/{id}` | Exibe uma pergunta específica               |
| `POST` | `/api/v1/vote`           | Registra o voto de um usuário               |
| `GET`  | `/api/v1/results/{id}`   | Exibe resultados da pergunta (se permitido) |

### Exemplo de voto:

```json
POST /api/v1/vote
{
  "user_id": 1,
  "question_id": 2,
  "answer_id": 5
}
```

### Exemplo de resposta:

```json
{
  "message": "Vote registered successfully. Showing results.",
  "results": {
    "question_id": 2,
    "title": "Qual o seu tipo de música favorito?",
    "results": [
      { "answer_id": 7, "title": "Rock", "votes_count": 10 },
      { "answer_id": 8, "title": "Pop", "votes_count": 15 }
    ]
  }
}
```

---

## 🧱 Estrutura de Pastas do Módulo

```
simple_voting_system/
├── src/
│   ├── Controller/
│   │   └── VotingApiController.php
│   ├── Entity/
│   │   ├── Question.php
│   │   ├── Answer.php
│   │   ├── Vote.php
│   │   ├── QuestionListBuilder.php
│   │   ├── AnswerListBuilder.php
│   │   └── VoteListBuilder.php
│   ├── Form/
│   └── Service/
│       └── VotingService.php
├── simple_voting_system.info.yml
├── simple_voting_system.services.yml
├── simple_voting_system.routing.yml
├── SimpleVotingSystem.postman_collection.json
└── dump.sql
```

---

## 🧮 Dados de Teste Incluídos

O arquivo `dump.sql` contém três perguntas pré-cadastradas com quatro respostas cada:

1️⃣ **Qual linguagem você mais gosta de programar?**
2️⃣ **Qual o seu tipo de música favorito?**
3️⃣ **Com que frequência você compra online?**

---

## ✅ Status Final

* [x] CRUD administrativo completo (Questions, Answers, Votes)
* [x] API externa implementada sem JSON:API
* [x] Voto único por usuário
* [x] Retorno de resultados conforme configuração
* [x] Documentação mínima + Collection Postman + dump.sql
