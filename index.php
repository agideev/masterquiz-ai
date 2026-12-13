<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MasterQuiz Pro</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.06) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.06) 0px, transparent 50%);
        }

        .main-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        /* ---------------- AI Composer ---------------- */
        .composer {
            border: 1.5px solid #e2e8f0;
            border-radius: 1.25rem;
            background: #ffffff;
            padding: 0.5rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .composer:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
        }
        .composer-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: none;
            outline: none;
            resize: none;
            background: transparent;
            font-size: 1rem;
            line-height: 1.5;
            color: #0f172a;
            min-height: 52px;
            max-height: 160px;
            overflow-y: auto;
        }
        .composer-input::placeholder {
            color: #94a3b8;
        }
        .composer-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.5rem 0.5rem 0.25rem 0.5rem;
        }

        /* ---------------- Stepper ---------------- */
        .stepper {
            display: flex;
            align-items: center;
            gap: 0.125rem;
            background: #f1f5f9;
            border-radius: 0.75rem;
            padding: 0.25rem;
        }
        .stepper-btn {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 0.5rem;
            color: #64748b;
            transition: all 0.15s ease;
            cursor: pointer;
            background: transparent;
            border: none;
        }
        .stepper-btn:hover {
            background: #ffffff;
            color: #0f172a;
        }
        .stepper-input {
            width: 28px;
            text-align: center;
            background: transparent;
            border: none;
            outline: none;
            font-weight: 700;
            color: #0f172a;
            font-size: 0.875rem;
            -moz-appearance: textfield;
        }
        .stepper-input::-webkit-inner-spin-button,
        .stepper-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* ---------------- Submit Button ---------------- */
        .btn-submit {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.125rem;
            background: #2563eb;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.875rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            white-space: nowrap;
        }
        .btn-submit:hover {
            background: #1d4ed8;
            box-shadow: 0 6px 16px -4px rgba(37, 99, 235, 0.4);
        }
        .btn-submit:active {
            transform: scale(0.98);
        }

        /* ---------------- Option cards ---------------- */
        .option-card {
            transition: all 0.2s ease;
        }

        .icon-holder {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="text-slate-800 min-h-screen flex flex-col items-center justify-center p-4">

    <div class="w-full max-w-2xl flex-1 flex flex-col justify-center">

        <!-- ============== HEADER / AI COMPOSER ============== -->
        <header class="main-card rounded-2xl p-5 sm:p-6 mb-6">
            <div class="flex items-center gap-3 mb-5">
                <img src="assets/img/masterquiz-logo.png" class="w-[140px] sm:w-[150px]" alt="MasterQuiz">
            </div>

            <!-- Modern AI composer -->
            <div class="composer">
                <textarea
                    id="input-tema"
                    rows="1"
                    placeholder="Sobre qual tema você quer aprender?"
                    class="composer-input"></textarea>

                <div class="composer-toolbar">
                    <!-- Question count stepper -->
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 hidden sm:inline">
                            Questões
                        </span>
                        <div class="stepper">
                            <button type="button" onclick="ajustarQtd(-1)" class="stepper-btn" aria-label="Diminuir">
                                <i data-lucide="minus" class="w-4 h-4"></i>
                            </button>
                            <input
                                type="number"
                                id="input-qtd"
                                value="10"
                                min="1"
                                max="10"
                                class="stepper-input">
                            <button type="button" onclick="ajustarQtd(1)" class="stepper-btn" aria-label="Aumentar">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="button" onclick="iniciarQuiz()" class="btn-submit">
                        <span>Gerar Quiz</span>
                        <i data-lucide="bot" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- ============== MAIN CONTENT ============== -->
        <main id="main-content" class="main-card rounded-3xl min-h-[450px] flex flex-col relative overflow-hidden">

            <!-- Welcome -->
            <div id="view-welcome" class="flex-1 flex flex-col items-center justify-center text-center p-8">
                <h2 class="text-xl font-semibold text-slate-700">Pronto para começar?</h2>
                <p class="text-slate-500 max-w-xs mx-auto mt-2">Escolha um tema acima para gerar as questões automaticamente.</p>
            </div>

            <!-- Loader -->
            <div id="view-loader" class="hidden flex-1 flex flex-col items-center justify-center">
                <div class="mb-4">
                    <i data-lucide="loader-circle" class="w-12 h-12 text-blue-600 animate-spin"></i>
                </div>
                <p class="text-blue-600 font-semibold animate-pulse">Buscando questões...</p>
            </div>

            <!-- Quiz -->
            <div id="view-quiz" class="hidden w-full p-6 sm:p-8">
                <div class="flex justify-between items-center mb-8 pb-6 border-b border-slate-100">
                    <div class="flex gap-6">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                            <span id="stat-acertos" class="font-bold text-slate-700">0</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                            <span id="stat-erros" class="font-bold text-slate-700">0</span>
                        </div>
                    </div>
                    <div id="progress-text" class="text-xs font-bold uppercase tracking-widest bg-blue-50 px-4 py-2 rounded-lg text-blue-600">
                        QUESTÃO 1 DE 6
                    </div>
                </div>

                <div id="pergunta-container"></div>
            </div>

            <!-- Result -->
            <div id="view-result" class="hidden flex-1 flex flex-col items-center justify-center text-center p-10">
                <div id="result-icon" class="mb-4"></div>
                <h2 class="text-3xl font-bold text-slate-900 mb-2">Resultado Final</h2>
                <p id="result-summary" class="text-slate-500 mb-8 text-lg"></p>
                <button onclick="resetar()" class="bg-slate-900 hover:bg-black text-white px-10 py-4 rounded-2xl font-bold transition-all shadow-lg">
                    Novo Quiz
                </button>
            </div>
        </main>

        <!-- ============== FOOTER ============== -->
        <footer class="mt-8 mb-4 text-center">
            <div class="flex flex-col items-center gap-3">
                <div class="flex gap-4 items-center">
                    <a href="https://agideev.github.io/portfolio/" target="_blank" class="flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                        Meu Portfólio
                    </a>
                </div>
                <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Desenvolvido por Agi Dev © 2026</p>
            </div>
        </footer>
    </div>

    <script>
        // ---------- Initialize Lucide icons ----------
        lucide.createIcons();

        // ============== Config ==============
        const MAX_QUESTOES = 10;
        let quizAtual = null;
        let indicePergunta = 0;
        let acertos = 0;
        let erros = 0;

        const temaInput = document.getElementById('input-tema');
        const qtdInput  = document.getElementById('input-qtd');

        // ---------- Auto-resize textarea ----------
        function autoResize() {
            temaInput.style.height = 'auto';
            temaInput.style.height = Math.min(temaInput.scrollHeight, 160) + 'px';
        }
        temaInput.addEventListener('input', autoResize);
        autoResize();

        // ---------- Enter to submit (Shift+Enter = newline) ----------
        temaInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                iniciarQuiz();
            }
        });

        // ---------- Question count sanity check ----------
        qtdInput.addEventListener('input', function () {
            let v = parseInt(this.value);
            if (isNaN(v) || v > MAX_QUESTOES) this.value = MAX_QUESTOES;
            if (v < 1) this.value = 1;
        });

        // ---------- Stepper buttons ----------
        function ajustarQtd(delta) {
            let v = (parseInt(qtdInput.value) || 0) + delta;
            v = Math.max(1, Math.min(MAX_QUESTOES, v));
            qtdInput.value = v;
        }

        // ============== Views ==============
        function switchView(viewId) {
            ['view-welcome', 'view-loader', 'view-quiz', 'view-result'].forEach(id => {
                document.getElementById(id).classList.add('hidden');
            });
            document.getElementById(viewId).classList.remove('hidden');
        }

        // ============== API integration ==============
        async function iniciarQuiz() {
            const tema = temaInput.value.trim();
            const qtd = qtdInput.value;

            if (!tema) {
                alert("Por favor, digite um tema para o quiz.");
                temaInput.focus();
                return;
            }

            switchView('view-loader');

            try {
                const params = new URLSearchParams({
                    tema: tema,
                    numero_questoes: qtd
                });

                const response = await fetch(`api.php?${params.toString()}`);

                if (!response.ok) throw new Error('Erro na resposta do servidor');

                const data = await response.json();

                if (data && data.perguntas && data.perguntas.length > 0) {
                    renderizarQuiz(data);
                } else {
                    throw new Error('Nenhuma pergunta encontrada para este tema.');
                }

            } catch (error) {
                console.error("Erro na API:", error);
                alert("Ops! " + error.message);
                switchView('view-welcome');
            }
        }

        function renderizarQuiz(data) {
            quizAtual = data;
            indicePergunta = 0;
            acertos = 0;
            erros = 0;
            atualizarStats();
            switchView('view-quiz');
            mostrarPergunta();
        }

        function mostrarPergunta() {
            const pergunta = quizAtual.perguntas[indicePergunta];
            const total = quizAtual.perguntas.length;

            document.getElementById('progress-text').innerText = `QUESTÃO ${indicePergunta + 1} DE ${total}`;

            const perguntaEscapada = escapeHTML(pergunta.pergunta);

            let html = `<h2 class="text-xl font-bold text-slate-800 mb-8 leading-snug">${perguntaEscapada}</h2>`;
            html += `<div class="space-y-4">`;

            pergunta.respostas.forEach((resp) => {
                html += `
                    <div onclick="verificarResposta(this, ${resp.correta})"
                         class="option-card group flex items-center justify-between border-2 border-slate-100 p-5 rounded-2xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all">
                        <span class="font-semibold text-slate-600">${escapeHTML(resp.texto)}</span>
                        <div class="icon-holder text-slate-300">
                            <i data-lucide="circle" class="w-5 h-5"></i>
                        </div>
                    </div>
                `;
            });

            html += `</div>`;
            document.getElementById('pergunta-container').innerHTML = html;

            // Initialize icons for newly rendered cards
            lucide.createIcons();
        }

        function verificarResposta(elemento, isCorreta) {
            const cards = document.querySelectorAll('.option-card');
            cards.forEach(c => c.style.pointerEvents = 'none');

            const iconHolder = elemento.querySelector('.icon-holder');

            if (isCorreta) {
                elemento.classList.replace('border-slate-100', 'border-emerald-500');
                elemento.classList.replace('hover:border-blue-500', 'border-emerald-500');
                elemento.classList.add('bg-emerald-50');
                iconHolder.innerHTML = '<i data-lucide="circle-check" class="w-6 h-6 text-emerald-500"></i>';
                acertos++;
            } else {
                elemento.classList.replace('border-slate-100', 'border-rose-500');
                elemento.classList.replace('hover:border-blue-500', 'border-rose-500');
                elemento.classList.add('bg-rose-50');
                iconHolder.innerHTML = '<i data-lucide="circle-x" class="w-6 h-6 text-rose-500"></i>';
                erros++;

                setTimeout(() => {
                    const indexCorreto = quizAtual.perguntas[indicePergunta].respostas.findIndex(r => r.correta);
                    const cardCorreto = document.querySelectorAll('.option-card')[indexCorreto];
                    cardCorreto.classList.add('border-emerald-500', 'bg-emerald-50');
                    cardCorreto.querySelector('.icon-holder').innerHTML =
                        '<i data-lucide="circle-check" class="w-6 h-6 text-emerald-500"></i>';
                    lucide.createIcons();
                }, 300);
            }

            lucide.createIcons();
            atualizarStats();

            setTimeout(() => {
                indicePergunta++;
                if (indicePergunta < quizAtual.perguntas.length) {
                    mostrarPergunta();
                } else {
                    finalizarQuiz();
                }
            }, 1500);
        }

        function atualizarStats() {
            document.getElementById('stat-acertos').innerText = acertos;
            document.getElementById('stat-erros').innerText = erros;
        }

        function finalizarQuiz() {
            switchView('view-result');
            const total = quizAtual.perguntas.length;
            const perc = Math.round((acertos / total) * 100);

            document.getElementById('result-icon').innerHTML = perc >= 70
                ? '<div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center"><i data-lucide="trophy" class="w-12 h-12 text-blue-600"></i></div>'
                : '<div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center"><i data-lucide="circle-alert" class="w-12 h-12 text-slate-400"></i></div>';

            document.getElementById('result-summary').innerHTML = `
                Você finalizou com <b>${acertos} acertos</b> de ${total}.<br>
                <span class="${perc >= 70 ? 'text-emerald-600' : 'text-blue-600'} font-bold">${perc}% de aproveitamento</span>
            `;

            lucide.createIcons();
        }

        function resetar() {
            temaInput.value = '';
            autoResize();
            switchView('view-welcome');
        }

        // ---------- XSS protection ----------
        function escapeHTML(str) {
            return String(str).replace(/[&<>"']/g, function (m) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[m];
            });
        }
    </script>
</body>
</html>
