@extends('layouts.app')

@section('title', 'Tattoo as Art | Arte na pele')

@section('content')
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="#inicio" aria-label="Tattoo as Art — início">
            <span class="brand-mark" aria-hidden="true">T</span>
            <span>TATTOO <small>AS ART</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
            <span class="sr-only">Abrir menu</span>
            <span class="menu-icon" aria-hidden="true"></span>
        </button>
        <nav class="main-nav" id="main-nav" aria-label="Navegação principal">
            <a href="#sobre">O estúdio</a>
            <a href="#trabalhos">Trabalhos</a>
            <a href="#demonstracao">Demonstração</a>
            <a class="nav-cta" href="#agendamento">Simular pedido <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>

<main id="conteudo">
    <section class="hero" id="inicio">
        <div class="hero-image" aria-hidden="true">
            <img src="{{ asset('images/execucao.jpg') }}" alt="" fetchpriority="high">
        </div>
        <div class="hero-shade"></div>
        <div class="hero-content">
            <p class="eyebrow"><span></span> TATUAGEM AUTORAL · PROJETO DE PORTFÓLIO</p>
            <h1>Arte que conta<br><em>a sua história.</em></h1>
            <p class="hero-copy">Ideias, referências e histórias transformadas em tatuagens feitas para acompanhar você.</p>
            <div class="hero-actions">
                <a class="button button-light" href="#agendamento">Experimente o formulário <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="#trabalhos">Conheça os trabalhos <span aria-hidden="true">↓</span></a>
            </div>
        </div>
    </section>

    <section class="intro section-pad" id="sobre">
        <div class="section-kicker"><span>01</span><span class="rule"></span><span>O estúdio</span></div>
        <div class="intro-grid">
            <div>
                <p class="eyebrow eyebrow-dark">SUA IDEIA, NOSSA CRIAÇÃO</p>
                <h2>Uma tattoo com<br><em>significado próprio.</em></h2>
            </div>
            <div class="intro-copy">
                <p>Com um olhar atento para cada história, o estúdio cria artes personalizadas e exclusivas. Do primeiro esboço aos cuidados depois da sessão, cada etapa é conduzida com atenção, diálogo e respeito à sua individualidade.</p>
                <a class="text-link text-link-dark" href="#agendamento">Conte sua ideia <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="feature-strip">
            <div><span class="feature-number">01</span><span>Arte pensada para você</span></div>
            <div><span class="feature-number">02</span><span>Conversa clara em cada etapa</span></div>
            <div><span class="feature-number">03</span><span>Orientação de cuidados</span></div>
        </div>
    </section>

    <section class="process section-pad">
        <div class="process-media">
            <video class="process-video" autoplay loop muted playsinline preload="metadata" poster="{{ asset('images/execucao.jpg') }}" aria-label="Vídeo de uma sessão de tatuagem">
                <source src="{{ asset('images/videotatto.mp4') }}" type="video/mp4">
                Seu navegador não suporta a reprodução de vídeo.
            </video>
            <span class="media-caption">DO PRIMEIRO TRAÇO AO RESULTADO FINAL</span>
        </div>
        <div class="process-copy">
            <div class="section-kicker section-kicker-light"><span>02</span><span class="rule"></span><span>O processo</span></div>
            <p class="eyebrow">CUIDADO EM CADA DETALHE</p>
            <h2>Da ideia à pele,<br><em>com intenção.</em></h2>
            <p>Vamos conversar sobre referências, estilo, tamanho e local da tatuagem. Assim, o desenho e a sessão começam com expectativas alinhadas e um plano feito para você.</p>
            <a class="button button-outline" href="#agendamento">Comece uma conversa <span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <section class="work section-pad" id="trabalhos">
        <div class="section-kicker"><span>03</span><span class="rule"></span><span>Trabalhos</span></div>
        <div class="work-heading">
            <div>
                <p class="eyebrow eyebrow-dark">TRAÇOS, IDEIAS E HISTÓRIAS</p>
                <h2>Feitas para <em>ficar.</em></h2>
            </div>
            <p>Alguns registros de trabalhos e momentos do estúdio.</p>
        </div>
        <div class="gallery">
            <figure class="gallery-card gallery-tall">
                <img src="{{ asset('images/feedback1.jpg') }}" alt="Registro de tatuagem feita no estúdio" loading="lazy">
                <figcaption><span>01</span> Trabalho autoral</figcaption>
            </figure>
            <figure class="gallery-card gallery-offset">
                <img src="{{ asset('images/feedback2.jpg') }}" alt="Detalhe de tatuagem feita no estúdio" loading="lazy">
                <figcaption><span>02</span> Detalhe de sessão</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="{{ asset('images/feedback3.jpg') }}" alt="Outro trabalho de tatuagem do estúdio" loading="lazy">
                <figcaption><span>03</span> Arte na pele</figcaption>
            </figure>
            <figure class="gallery-card gallery-offset-small">
                <img src="{{ asset('images/feedback4.jpg') }}" alt="Registro de trabalho finalizado" loading="lazy">
                <figcaption><span>04</span> Trabalho finalizado</figcaption>
            </figure>
        </div>
        <div class="gallery-cta"><p>Tem uma ideia em mente?</p><a class="text-link text-link-dark" href="#agendamento">Vamos conversar <span aria-hidden="true">↗</span></a></div>
    </section>

    <section class="location section-pad" id="demonstracao">
        <div class="location-copy">
            <div class="section-kicker section-kicker-light"><span>04</span><span class="rule"></span><span>Demonstração</span></div>
            <p class="eyebrow">EXPERIMENTE A SOLICITAÇÃO</p>
            <h2>Seu projeto<br><em>começa aqui.</em></h2>
            <p>Este site é uma demonstração de portfólio, não um estúdio em atendimento. Experimente o formulário com dados fictícios, sem realizar um agendamento real.</p>
            <a class="button button-light" href="#agendamento">Simular pedido <span aria-hidden="true">↗</span></a>
        </div>
        <ol class="demo-steps" aria-label="Etapas da demonstração">
            <li><span>01</span><div><strong>Escolha o estilo</strong><p>Imagine o local e o tamanho da sua tatuagem.</p></div></li>
            <li><span>02</span><div><strong>Descreva a ideia</strong><p>Use referências e informações fictícias.</p></div></li>
            <li><span>03</span><div><strong>Veja o resumo</strong><p>Confira o pedido simulado, sem enviar mensagem.</p></div></li>
        </ol>
    </section>

    <section class="booking section-pad" id="agendamento">
        <div class="booking-heading">
            <p class="eyebrow eyebrow-dark">SEU PRÓXIMO CAPÍTULO</p>
            <h2>Conte a sua <em>ideia.</em></h2>
            <p>Preencha os detalhes fictícios para ver uma prévia do pedido. Nenhuma mensagem será enviada e nenhum atendimento será agendado.</p>
        </div>
        <form class="booking-form" id="booking-form">
            <fieldset class="booking-fields" disabled>
                <legend class="sr-only">Dados fictícios do pedido</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="nome">Nome fictício</label>
                        <input id="nome" name="nome" type="text" autocomplete="off" placeholder="Ex.: Pessoa Exemplo" maxlength="80" required>
                    </div>
                    <div class="field">
                        <label for="estilo">Estilo desejado</label>
                        <select id="estilo" name="estilo" required>
                            <option value="" selected disabled>Selecione uma opção</option>
                            <option>Fine line</option><option>Blackwork</option><option>Geométrica</option><option>Outro</option><option>Ainda não sei</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="local-corpo">Local do corpo</label>
                        <select id="local-corpo" name="local" required>
                            <option value="" selected disabled>Selecione uma opção</option>
                            <option>Braço</option><option>Perna</option><option>Peito</option><option>Costas</option><option>Outro</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="tamanho">Tamanho aproximado</label>
                        <select id="tamanho" name="tamanho" required>
                            <option value="" selected disabled>Selecione uma opção</option>
                            <option>Pequena</option><option>Média</option><option>Grande</option><option>Ainda não sei</option>
                        </select>
                    </div>
                    <div class="field field-wide">
                        <label for="ideia">Fale um pouco sobre sua ideia</label>
                        <textarea id="ideia" name="ideia" rows="4" placeholder="Ex.: desenho geométrico com linhas finas" maxlength="500" required></textarea>
                    </div>
                </div>
                <button class="button button-dark" type="submit">Simular pedido <span aria-hidden="true">↗</span></button>
            </fieldset>
            <p class="form-note" id="form-status" role="status" aria-live="polite">Ative o JavaScript para usar a demonstração. Nenhum pedido será enviado.</p>
            <section class="booking-preview" id="booking-preview" aria-labelledby="booking-preview-title" hidden>
                <h3 id="booking-preview-title">Resumo do pedido simulado</h3>
                <pre id="booking-preview-text"></pre>
            </section>
        </form>
    </section>
</main>

<footer class="site-footer">
    <a class="brand brand-footer" href="#inicio"><span class="brand-mark" aria-hidden="true">T</span><span>TATTOO <small>AS ART</small></span></a>
    <p>Projeto demonstrativo de portfólio. Sem atendimento real.</p>
    <a class="footer-top" href="#inicio">Voltar ao topo ↑</a>
    <small class="copyright">© {{ date('Y') }} Tattoo as Art</small>
</footer>
@endsection
