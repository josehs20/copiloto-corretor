---

### 5. Arquivo: `04_geracao_de_pdf.md`

```markdown
# 04 - Geração de Ficha Técnica em PDF

## Objetivo
Criar um documento em PDF padronizado e com design premium para o corretor enviar ao cliente no WhatsApp.

## Pacote Recomendado
- Instale `barryvdh/laravel-dompdf` (por ser simples e não exigir containers Headless Chrome no Docker).

## Estrutura do Template
- Crie a view `resources/views/pdf/ficha_imovel.blade.php`.
- **Importante:** O DomPDF tem limitações com CSS moderno (Flexbox/Grid). O template DEVE usar tabelas HTML clássicas (`<table>`, `<tr>`, `<td>`) ou divs com `float` básico para estruturar o layout, mantendo o visual limpo.
- Embutir imagens em Base64 ou caminhos absolutos (incluindo a logo da imobiliária e a foto de perfil do corretor).

## Serviço Dedicado (`app/Services/PDFGeneratorService.php`)
- Método `generate(Property $property): string`
- Carrega a view Blade passando os dados gerados pela IA.
- Configura o tamanho do papel (A4).
- Salva o arquivo em `storage/app/public/pdfs/`.
- Retorna o caminho ou URL do arquivo salvo.

## Adição no Fluxo
No `AdGeneratorController`, após o commit da transação, dispare a geração do PDF e atualize o registro da `Property` com o `pdf_path`.