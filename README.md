# Masterquiz AI

**Masterquiz AI** is an AI-powered quiz generation system that allows users to create questions about any topic of their choice. Users can specify the number of questions they want, and artificial intelligence generates a customized quiz based on their selected subject.

## 📸 Screenshot

![Masterquiz AI Homepage](./screenshots/home.png)

## ✨ Features

- **AI-Powered Question Generation:** Generate questions automatically using artificial intelligence.
- **Custom Topics:** Choose any subject or topic for your quiz.
- **Custom Question Count:** Decide how many questions you want to generate.
- **Dynamic Content:** Generate quizzes tailored to your learning needs.
- **Simple Interface:** Enjoy a clean and intuitive user experience.

## 🛠️ Technologies

- **PHP** – Backend development and application logic.
- **Tailwind CSS** – Responsive styling and user interface design.
- **Lucide Icons** – Modern and lightweight interface icons.
- **Groq API** – AI-powered question generation using fast LLM inference.

## 📋 Requirements

Before installing Masterquiz AI, make sure you have:

- **PHP** – Required to run the backend.
- **Apache Web Server** – Required to serve the application locally.
- **XAMPP or Laragon** – A local development environment with Apache and PHP.
- **Groq API Key** – Required for AI-powered question generation.
- **Web Browser** – Chrome, Firefox, Edge, or another modern browser.

## 🤖 Groq API

Masterquiz AI uses the **[Groq API](https://groq.com/)** to generate quiz questions through large language models (LLMs).

Groq provides a high-performance inference platform designed to run AI models with low latency and fast response times.

The project uses the following model:

`openai/gpt-oss-120b`

### Getting Started with Groq

1. Visit [Groq Console](https://console.groq.com/).
2. Create an account or sign in.
3. Generate an API key.
4. Add your API key to the project's `.env` file.

**Note:** Groq offers a free usage tier with rate limits. Usage limits and model availability may change over time. Check the [official documentation](https://console.groq.com/docs) for current details.

## 🚀 Installation

### 1. Install a local server

Download and install one of the following:

- [XAMPP](https://www.apachefriends.org/)
- [Laragon](https://laragon.org/)

Make sure Apache and PHP are installed and configured.

### 2. Clone the repository

```bash
git clone https://github.com/agideev/masterquiz.git
```

### 3. Move the project into your server directory

For XAMPP, place the project inside:

```text
C:\xampp\htdocs\masterquiz
```

For Laragon, place it inside:

```text
C:\laragon\www\masterquiz
```

### 4. Configure environment variables

Create a `.env` file in the project root directory.

An example configuration is available in `.env.example`.

Add your Groq API credentials:

```env
GROQ_API_KEY=gsk_your_api_key_here
GROQ_MODEL=openai/gpt-oss-120b
```

Replace `gsk_your_api_key_here` with your actual Groq API key.

### 5. Start the server

Open XAMPP or Laragon and start the Apache service.

### 6. Access Masterquiz AI

Open your browser and navigate to:

**http://localhost/masterquiz/**

You're ready to use Masterquiz AI!

## 🔐 Security

- Never commit your actual `.env` file.
- Never expose your Groq API key publicly.
- Keep your API credentials private.

## 🤝 Contributing

Contributions are welcome!

If you would like to improve Masterquiz AI, fix bugs, suggest new features, or contribute to its development, feel free to collaborate.

### How to contribute

1. Fork this repository.
2. Create a new branch:

   ```bash
   git checkout -b feature/your-feature
   ```

3. Make your changes.
4. Commit your changes:

   ```bash
   git commit -m "Add: your feature description"
   ```

5. Push your branch:

   ```bash
   git push origin feature/your-feature
   ```

6. Open a Pull Request.

Every contribution is appreciated!

## 📄 License

This project is open to community contributions. Please check the repository for licensing information.

---

**Built with ❤️ using PHP, Tailwind CSS, and Groq AI.**
