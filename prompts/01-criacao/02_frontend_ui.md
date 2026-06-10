# 02 - Frontend e UI Premium

## Objetivo
Criar uma interface limpa, luxuosa e focada em conversão utilizando Blade Templates e Bootstrap 5 (CDN), sem frameworks reativos complexos.

## Diretrizes de Design Premium (Obrigatório)
1. **Tipografia:** Importe a fonte `Inter` ou `Outfit` via Google Fonts e defina no body.
2. **Cores:**
   - Primária: Azul Marinho (`#0F172A` ou `#1E3A8A`).
   - Fundo: Cinza muito claro (`#F8FAFC`).
   - Texto principal: Grafite (`#334155`).
3. **Custom CSS (`public/css/custom.css`):**
   - Sobrescreva variáveis do Bootstrap para remover cantos duros. Use `border-radius: 12px` nos cards.
   - Aplique *soft shadows* (`box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1)`).
   - Aumente o padding interno de botões e cards (whitespace generoso).

## Views a serem criadas
- `layouts.app`: Header minimalista (Logo à esquerda, Avatar e Créditos à direita) e Footer.
- `dashboard.index`: Interface principal dividida em duas colunas (ou abas verticais).
  - **Área de Input:** Botão grande de gravar áudio (ícone de microfone) e textarea de fallback.
  - **Área de Output:** Componente de Abas do Bootstrap (Portais, Instagram, WhatsApp).

## Interações Vanilla JS (`public/js/app.js`)
1. **MediaRecorder API:** Script para capturar o áudio do navegador, criar um Blob (`audio/webm` ou `audio/mp3`) e enviar via AJAX/Fetch para a rota de upload. O botão deve mudar de estado visual (Gravando...).
2. **Copiar Texto:** Script que seleciona o texto da aba ativa, envia para a área de transferência (`navigator.clipboard`) e muda o botão para "Copiado! ✅" por 3 segundos.