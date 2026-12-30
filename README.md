# Tattoo as Art

Site institucional para apresentar o trabalho de um estúdio de tatuagem e facilitar o primeiro contato com pessoas interessadas em uma sessão. O projeto reúne a apresentação do estúdio, registros de trabalhos, informações sobre o processo e um formulário que prepara uma conversa pelo WhatsApp.

## O que foi desenvolvido

- **Página inicial** com identidade visual, imagem de destaque e acesso às principais seções.
- **Apresentação do estúdio** com uma descrição do atendimento e das etapas do processo.
- **Galeria** com imagens de trabalhos e legendas.
- **Localização** com um mapa incorporado do OpenStreetMap e um link para ampliá-lo.
- **Formulário de agendamento** com nome, telefone, local do corpo, tamanho aproximado e descrição da ideia.
- **Navegação responsiva** com menu para telas menores, rótulos dos campos e indicação de estado para tecnologias assistivas.

## Como funciona o contato

Ao preencher os campos obrigatórios e continuar, o navegador prepara uma mensagem com os dados informados e abre o WhatsApp. A pessoa pode revisar e enviar a mensagem no próprio aplicativo. O formulário não grava solicitações no banco de dados e não confirma uma sessão automaticamente.

O destino do WhatsApp está definido em `resources/js/app.js`. O número e a localização exibida no mapa devem ser revisados para cada estúdio antes da publicação.

## Tecnologias

- **Laravel e PHP** organizam a aplicação e a rota da página inicial.
- **Blade** compõe o layout e o conteúdo da página.
- **CSS** define a identidade visual e a adaptação a diferentes telas.
- **JavaScript** controla o menu e prepara a mensagem do formulário.
- **Vite** reúne os arquivos de estilo e JavaScript para o navegador.

## Organização do projeto

| Caminho | Responsabilidade |
| --- | --- |
| `routes/web.php` | Rota da página inicial |
| `resources/views/home.blade.php` | Seções e formulário |
| `resources/views/layouts/app.blade.php` | Estrutura compartilhada da página |
| `resources/css/app.css` | Estilos e adaptação para diferentes telas |
| `resources/js/app.js` | Menu e integração com WhatsApp |
| `public/images/` | Imagens e vídeo apresentados no site |
