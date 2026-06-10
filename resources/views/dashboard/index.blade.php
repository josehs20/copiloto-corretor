@extends('layouts.app')

@section('title', 'Dashboard - Copiloto Corretor')

@section('content')
<div class="row g-4">
    <!-- Input Area -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Input do Imóvel</h5>
                <p class="text-muted small mb-4">Grave um áudio descrevendo o imóvel (a transcrição é feita no navegador) ou digite manualmente.</p>

                <!-- Campos obrigatórios -->
                <div class="mb-3">
                    <label class="form-label fw-medium small">Informações necessárias para o anúncio:</label>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($requiredFields as $field)
                            <span class="badge bg-light text-dark border px-2 py-1 small required-field-badge" data-field="{{ $field }}">
                                ⬜ {{ $field }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Audio Recording & Transcription -->
                <div class="text-center mb-4">
                    <button id="record-btn" class="btn btn-outline-primary btn-lg rounded-circle p-4" style="width: 80px; height: 80px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z"/>
                            <path d="M10 1a2 2 0 1 0-4 0v6a2 2 0 0 0 4 0V1z"/>
                        </svg>
                    </button>
                    <div id="recording-status" class="mt-2 small text-muted">Clique para gravar</div>
                </div>

                <!-- Questions Area (aparece quando a IA pede mais informações) -->
                <div id="questions-area" class="mb-3 d-none">
                    <label class="form-label fw-medium">Precisamos de mais informações</label>
                    <div id="questions-list" class="mb-2"></div>
                    <textarea id="answers-input" class="form-control" rows="3" placeholder="Responda às perguntas acima..."></textarea>
                    <button id="send-answers-btn" class="btn btn-secondary w-100 mt-2 py-2 fw-semibold">
                        Enviar Respostas
                    </button>
                </div>

                <!-- Text Fallback -->
                <div class="mb-3">
                    <label for="raw-input" class="form-label fw-medium">Descrição do imóvel</label>
                    <textarea id="raw-input" class="form-control" rows="6" placeholder="Fale ou digite a descrição do imóvel. Ex: Apartamento de 2 quartos, 1 suíte, vaga de garagem..."></textarea>
                </div>

                <button id="generate-btn" class="btn btn-primary w-100 py-3 fw-semibold" disabled>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-7.5.5V12a.5.5 0 0 0 1 0V8.5H13a.5.5 0 0 0 0-1H9.5V4a.5.5 0 0 0-1 0v3.5H5a.5.5 0 0 0 0 1h3.5z"/>
                    </svg>
                    Gerar Anúncios
                </button>

                <div id="generation-status" class="mt-3 small text-center d-none">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    Gerando anúncios...
                </div>
            </div>
        </div>
    </div>

    <!-- Output Area -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Anúncios Gerados</h5>

                <!-- Nav tabs -->
                <ul class="nav nav-tabs" id="adTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="portal-tab" data-bs-toggle="tab" data-bs-target="#portal" type="button" role="tab">
                            Portais
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="instagram-tab" data-bs-toggle="tab" data-bs-target="#instagram" type="button" role="tab">
                            Instagram
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="whatsapp-tab" data-bs-toggle="tab" data-bs-target="#whatsapp" type="button" role="tab">
                            WhatsApp
                        </button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content mt-3" id="adTabsContent">
                    <div class="tab-pane fade show active" id="portal" role="tabpanel">
                        <div id="portal-content" class="ad-content p-3 bg-white rounded border">
                            <p class="text-muted text-center py-5">Seus anúncios aparecerão aqui após a geração.</p>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm mt-2 copy-btn" data-target="portal-content">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                                <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
                                <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
                            </svg>
                            Copiar
                        </button>
                    </div>
                    <div class="tab-pane fade" id="instagram" role="tabpanel">
                        <div id="instagram-content" class="ad-content p-3 bg-white rounded border">
                            <p class="text-muted text-center py-5">Seus anúncios aparecerão aqui após a geração.</p>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm mt-2 copy-btn" data-target="instagram-content">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                                <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
                                <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
                            </svg>
                            Copiar
                        </button>
                    </div>
                    <div class="tab-pane fade" id="whatsapp" role="tabpanel">
                        <div id="whatsapp-content" class="ad-content p-3 bg-white rounded border">
                            <p class="text-muted text-center py-5">Seus anúncios aparecerão aqui após a geração.</p>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm mt-2 copy-btn" data-target="whatsapp-content">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                                <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
                                <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
                            </svg>
                            Copiar
                        </button>
                    </div>
                </div>

                <!-- PDF Download -->
                <div class="mt-4 d-none" id="pdf-section">
                    <a id="pdf-link" href="#" class="btn btn-outline-primary w-100" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                            <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                            <path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z"/>
                        </svg>
                        Baixar Ficha Técnica (PDF)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const recordBtn = document.getElementById('record-btn');
    const rawInput = document.getElementById('raw-input');
    const generateBtn = document.getElementById('generate-btn');
    const recordingStatus = document.getElementById('recording-status');
    const generationStatus = document.getElementById('generation-status');
    const questionsArea = document.getElementById('questions-area');
    const questionsList = document.getElementById('questions-list');
    const answersInput = document.getElementById('answers-input');
    const sendAnswersBtn = document.getElementById('send-answers-btn');

    // Estado para o fluxo de perguntas
    let previousText = '';
    let isAwaitingAnswers = false;

    // Web Speech API para transcrição no navegador
    let recognition = null;
    let isRecording = false;

    // Verifica suporte: Chrome usa webkitSpeechRecognition, Firefox não suporta nativamente
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (SpeechRecognition) {
        recognition = new SpeechRecognition();
        recognition.lang = 'pt-BR';
        recognition.continuous = true;
        recognition.interimResults = true;
        recognition.maxAlternatives = 1;

        recognition.onresult = (event) => {
            let finalTranscript = '';
            for (let i = event.resultIndex; i < event.results.length; i++) {
                const transcript = event.results[i][0].transcript;
                if (event.results[i].isFinal) {
                    finalTranscript += transcript;
                }
            }
            if (finalTranscript) {
                // Se estiver no modo de perguntas, transcreve no campo de respostas
                if (isAwaitingAnswers) {
                    answersInput.value += (answersInput.value ? ' ' : '') + finalTranscript;
                } else {
                    rawInput.value += (rawInput.value ? ' ' : '') + finalTranscript;
                    rawInput.dispatchEvent(new Event('input'));
                }
            }

            // Mostra resultados parciais no placeholder
            const last = event.results[event.results.length - 1];
            if (!last.isFinal) {
                recordingStatus.textContent = 'Transcrevendo: ' + last[0].transcript;
            }
        };

        recognition.onerror = (event) => {
            console.error('Speech recognition error', event.error);
            if (event.error === 'not-allowed') {
                recordingStatus.textContent = 'Permissão de microfone negada. Digite manualmente.';
            } else if (event.error === 'no-speech') {
                recordingStatus.textContent = 'Nenhum áudio detectado. Tente novamente.';
            } else {
                recordingStatus.textContent = 'Erro na transcrição: ' + event.error;
            }
            stopRecording();
        };

        recognition.onend = () => {
            if (isRecording) {
                // Restarta automaticamente se ainda estiver no modo gravação
                try {
                    recognition.start();
                } catch (e) {
                    // ignora se já iniciou
                }
            } else {
                recordingStatus.textContent = 'Gravação finalizada ✓';
                recordingStatus.classList.remove('text-danger');
                recordingStatus.classList.add('text-success');
                updateGenerateButton();
            }
        };
    } else {
        recordBtn.disabled = true;
        recordingStatus.textContent = 'Transcrição por voz não disponível neste navegador. Use Chrome ou Edge.';
    }

    function stopRecording() {
        isRecording = false;
        if (recognition) {
            try { recognition.stop(); } catch (e) {}
        }
        recordBtn.classList.remove('btn-danger');
        recordBtn.classList.add('btn-outline-primary');
        recordBtn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z"/>
                <path d="M10 1a2 2 0 1 0-4 0v6a2 2 0 0 0 4 0V1z"/>
            </svg>
        `;
        updateGenerateButton();
    }

    recordBtn.addEventListener('click', () => {
        if (!recognition) return;

        if (!isRecording) {
            // Inicia gravação
            isRecording = true;
            recordBtn.classList.remove('btn-outline-primary');
            recordBtn.classList.add('btn-danger');
            recordBtn.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                    <rect width="10" height="10" x="3" y="3" rx="2"/>
                </svg>
            `;
            recordingStatus.textContent = 'Gravando e transcrevendo...';
            recordingStatus.classList.remove('text-success', 'text-muted');
            recordingStatus.classList.add('text-danger');
            try {
                recognition.start();
            } catch (e) {
                // já está rodando
            }
        } else {
            stopRecording();
        }
    });

    function updateGenerateButton() {
        if (rawInput.value.trim().length > 0) {
            generateBtn.disabled = false;
        } else {
            generateBtn.disabled = true;
        }
    }

    function updateRequiredFields() {
        const text = rawInput.value.toLowerCase();
        document.querySelectorAll('.required-field-badge').forEach(badge => {
            const field = badge.dataset.field.toLowerCase();
            // Verifica se palavras-chave do campo aparecem no texto
            const words = field.split(/\s+/);
            const found = words.some(word => word.length > 3 && text.includes(word));
            if (found) {
                badge.innerHTML = '✅ ' + badge.dataset.field;
                badge.classList.remove('bg-light', 'text-dark');
                badge.classList.add('bg-success', 'text-white');
            } else {
                badge.innerHTML = '⬜ ' + badge.dataset.field;
                badge.classList.remove('bg-success', 'text-white');
                badge.classList.add('bg-light', 'text-dark');
            }
        });
    }

    rawInput.addEventListener('input', () => {
        updateGenerateButton();
        updateRequiredFields();
    });

    async function sendRequest(text, prevText = '') {
        let url = '{{ route("generate") }}?text=' + encodeURIComponent(text);
        if (prevText) {
            url += '&previous_text=' + encodeURIComponent(prevText);
        }

        const response = await fetch(url);
        return await response.json();
    }

    function showResults(result) {
        document.getElementById('portal-content').innerHTML = `<p class="mb-0">${result.data.portal_text || ''}</p>`;
        document.getElementById('instagram-content').innerHTML = `<p class="mb-0">${result.data.instagram_text || ''}</p>`;
        document.getElementById('whatsapp-content').innerHTML = `<p class="mb-0">${result.data.whatsapp_text || ''}</p>`;

        if (result.data.pdf_path) {
            document.getElementById('pdf-link').href = result.data.pdf_path;
            document.getElementById('pdf-section').classList.remove('d-none');
        }

        const creditsEl = document.getElementById('credits-display');
        if (creditsEl) creditsEl.textContent = result.credits;
    }

    // Armazena sugestões da IA para cada pergunta
    let pendingSuggestions = [];

    function showQuestions(result) {
        isAwaitingAnswers = true;
        previousText = result.partial_text;
        questionsArea.classList.remove('d-none');
        rawInput.disabled = true;
        generateBtn.disabled = true;

        // Limpa o estado anterior
        questionsList.innerHTML = '';
        pendingSuggestions = [];
        answersInput.value = '';

        // Mostra as perguntas como cards clicáveis
        result.questions.forEach((q, index) => {
            // Extrai sugestão entre parênteses se existir (formato: pergunta (sugestão: valor))
            let questionText = q;
            let suggestion = '';

            const match = q.match(/^(.+?)\s*\(sugest[ãa]o:\s*([^)]+)\)\s*$/i);
            if (match) {
                questionText = match[1].trim();
                suggestion = match[2].trim();
            } else {
                const simpleMatch = q.match(/\(([^)]+)\)/);
                if (simpleMatch) {
                    suggestion = simpleMatch[1].replace(/^sugest[ãa]o:?\s*/i, '').trim();
                }
            }

            pendingSuggestions.push(suggestion);

            const card = document.createElement('div');
            card.className = 'card mb-2 question-card border-info';
            card.style.cursor = 'pointer';
            card.innerHTML = `
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <small class="text-muted">${index + 1}.</small>
                            <div class="small fw-medium">${questionText}</div>
                            ${suggestion ? `<div class="text-muted small mt-1">💡 Sugestão: <em>${suggestion}</em></div>` : ''}
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-info ms-2 add-suggestion-btn" data-index="${index}">
                            Adicionar
                        </button>
                    </div>
                </div>
            `;
            questionsList.appendChild(card);
        });

        // Event listener para o botão "Adicionar"
        questionsList.querySelectorAll('.add-suggestion-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const idx = parseInt(e.currentTarget.dataset.index);
                const suggestion = pendingSuggestions[idx];
                if (suggestion) {
                    const current = answersInput.value.trim();
                    answersInput.value = current ? current + '; ' + suggestion : suggestion;
                } else {
                    alert('Não há sugestão para esta pergunta. Digite manualmente.');
                }
            });
        });

        // Permite clicar no card inteiro para adicionar
        questionsList.querySelectorAll('.question-card').forEach(card => {
            card.addEventListener('click', (e) => {
                if (e.target.closest('.add-suggestion-btn')) return;
                const btn = card.querySelector('.add-suggestion-btn');
                if (btn) btn.click();
            });
        });

        answersInput.focus();
    }

    // Envio inicial (primeira descrição)
    generateBtn.addEventListener('click', async () => {
        if (isAwaitingAnswers) return;

        generationStatus.classList.remove('d-none');
        generateBtn.disabled = true;

        try {
            const result = await sendRequest(rawInput.value.trim());

            if (!result.success) {
                alert('Erro: ' + (result.message || 'Erro ao gerar anúncios'));
            } else if (result.incomplete) {
                showQuestions(result);
            } else {
                showResults(result);
            }
        } catch (error) {
            console.error('Erro na requisição:', error);
            alert('Erro de conexão. Tente novamente.');
        } finally {
            generationStatus.classList.add('d-none');
            generateBtn.disabled = false;
        }
    });

    // Envio das respostas complementares
    sendAnswersBtn.addEventListener('click', async () => {
        if (!isAwaitingAnswers || !answersInput.value.trim()) return;

        generationStatus.classList.remove('d-none');
        sendAnswersBtn.disabled = true;
        answersInput.disabled = true;

        try {
            const result = await sendRequest(answersInput.value.trim(), previousText);

            if (!result.success) {
                alert('Erro: ' + (result.message || 'Erro ao gerar anúncios'));
            } else if (result.incomplete) {
                // Ainda faltam informações, atualiza as perguntas
                showQuestions(result);
            } else {
                // Gerou com sucesso, mostra resultados
                isAwaitingAnswers = false;
                questionsArea.classList.add('d-none');
                rawInput.disabled = false;
                showResults(result);
            }
        } catch (error) {
            console.error('Erro na requisição:', error);
            alert('Erro de conexão. Tente novamente.');
        } finally {
            generationStatus.classList.add('d-none');
            sendAnswersBtn.disabled = false;
            answersInput.disabled = false;
        }
    });

    // Copy buttons
    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const targetId = btn.dataset.target;
            const content = document.getElementById(targetId);
            const text = content.innerText;

            try {
                await navigator.clipboard.writeText(text);
                btn.innerHTML = 'Copiado! ✅';
                setTimeout(() => {
                    btn.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                            <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
                            <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
                        </svg>
                        Copiar
                    `;
                }, 3000);
            } catch (err) {
                alert('Erro ao copiar texto');
            }
        });
    });
});
</script>
@endpush