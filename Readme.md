# 🎬 Manager Movie

> Plataforma de curadoria e avaliação de filmes.
>
> Projeto desenvolvido para consolidar conceitos de PHP 8.4 puro, organização MVC e componentização de UI.

---

## 📖 Sobre o projeto

O **Manager Movie** é uma evolução direta do aprendizado aplicado no  *DevShelf* , focado em uma arquitetura mais limpa e em uma experiência de usuário (UX) mais refinada. O sistema funciona como um catálogo pessoal onde entusiastas do cinema podem gerenciar e avaliar obras.

### Principais Diferenciais:

* **Arquitetura MVC:** Separação clara entre Models (lógica de dados), Views (interface) e Controllers (fluxo).
* **Componentização:** Uso de componentes reutilizáveis para Cards de filmes, barra de navegação tela de login e sistemas de avaliação (estrelas).
* **UI Dinâmica:** Modal de avaliação com efeito *backdrop-blur* e preview de imagem em tempo real no cadastro. (uso do js apenas para isso, pois PHP nao tem está capacidade)

  ![1772132018189](image/Readme/1772132018189.png)

  ![1772131681439](image/Readme/1772131681439.png)

![1772131750438](image/Readme/1772131750438.png)

![1772131784615](image/Readme/1772131784615.png)

---

## 🚀 Tecnologias utilizadas

* **PHP 8.4** (com uso de `match`, `named arguments` e `readonly properties`)
* **TailwindCSS** (Customizado com extensões de `aspect-ratio` e `line-clamp`)
* **Phosphor Icons** (Para ícones dinâmicos de estrelas e interface)
* **SQLite** (Portabilidade e facilidade de desenvolvimento)

---

## 🏗 Estrutura da Aplicação

O projeto segue uma estrutura organizada para facilitar a escalabilidade:

![MVC architectural pattern diagram, gerada com IA](https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcTmdBzvVuG7W8IkmdK9fN6xu4Hk4Sbwn88e563rgOgiHQmGKdsUHtU-rSBUZAwTfwvIXTamE8F2OWkSS5OBz8QtF5I0TSululg_aBV0ZjOU9VQxV_E)

```
project-root/
│
├── app/
│   ├── controllers/    # Processamento de requisições e regras de negócio
│   ├── models/         # Classes de dados e consultas SQL (Active Record)
│   └── views/          # Templates HTML e Componentes (header, footer, cards)
│
├── core/               # Funções globais, Database wrapper e Router
├── config/             # Configurações de ambiente e banco de dados
├── public/             # Ponto de entrada (index.php), assets e uploads
└── database/           # Schema SQL e sementes do banco
```

---

## 🔐 Funcionalidades

### 🎥 Gestão de Filmes

* **Grid Responsivo:** Listagem adaptativa com efeito hover e tratamento de proporção de pôster (`aspect-[2/3]`).
* **Filtro Inteligente:** Busca dinâmica por título e filtragem por usuário.
* **Upload de Capa:** Sistema de upload com geração de nomes únicos via hash e validação de formato.

### ⭐ Sistema de Avaliação (Review System)

* **Média Automática:** Cálculo da nota do filme (`AVG(note)`) via SQL.
* **Modal Interativo:** Interface de avaliação que não quebra o layout, utilizando desfoque de fundo e inputs customizados.
* **Feedback Visual:** Sistema de 5 estrelas que suporta notas cheias e parciais.

### 👤 Autenticação

* Registro e Login com proteção contra acessos não autorizados.
* Uso de `password_hash` e `password_verify` para segurança de credenciais.

---

## 🧠 Evolução Arquitetural

Diferente de versões anteriores, o **Manager Movie** implementa:

1. **Helper de Validação:** Centralização de erros para evitar que o layout "pule" ao exibir mensagens de erro.
2. **Métodos Estáticos nos Models:** Consultas complexas com `JOINs` e `GROUP BY` encapsuladas dentro das classes `Movie`, `User` e `Evaluation`.
3. **Componentização de HTML:** Fragmentos de código (como as estrelas e o card) são injetados, facilitando a manutenção visual.

---

## 🛠 Como rodar o projeto

### 1️⃣ Clone e Configuração

```
git clone https://github.com/VictorIshizuka/manager-movie-php.git
cd manager-movie-php
```

### 2️⃣ Inicialização do Banco

* Certifique-se de que o SQLite está habilitado no seu PHP.
* O banco será criado automaticamente ao rodar as migrations ou importar o `schema.sql`.

### 3️⃣ Servidor de Desenvolvimento

```
php -S localhost:8000 -t public/
```

Acesse no navegador: `http://localhost:8000`

---

## 👨‍💻 Autor

**Victor Ishizuka**

> Desenvolvedor focado em construir aplicações PHP sólidas e bem estruturadas.
