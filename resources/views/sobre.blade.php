@extends("layouts.app")
    @section("app")
    <!-- HERO / TOPO -->
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold display-5 mb-3">Sobre Nós</h1>
        <p class="fs-5 col-md-8 mx-auto">
            A <strong>Global Seguro</strong> é uma seguradora comprometida com a proteção de pessoas,
            bens e negócios, oferecendo soluções modernas, seguras e confiáveis.
        </p>
    </div>
</section>

<!-- QUEM SOMOS -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <h2 class="fw-bold text-primary mb-3">Quem Somos</h2>
                <p class="text-muted">
                    A Global Seguro atua no mercado com foco na excelência, transparência e inovação.
                    Trabalhamos para garantir tranquilidade aos nossos clientes, oferecendo serviços
                    personalizados e acompanhamento contínuo.
                </p>
                <p class="text-muted">
                    Com uma equipa qualificada e tecnologia avançada, proporcionamos uma gestão eficiente
                    dos seguros, desde a contratação até a renovação.
                </p>
            </div>

            <div class="col-md-6 text-center">
                <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216"
                     class="img-fluid rounded shadow"
                     alt="Global Seguro">
            </div>
        </div>
    </div>
</section>

<!-- MISSÃO VISÃO VALORES -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow border-0">
                    <div class="card-body">
                        <i class="bi bi-bullseye fs-1 text-success"></i>
                        <h4 class="fw-bold mt-3">Missão</h4>
                        <p class="text-muted">
                            Proteger o que é mais importante para os nossos clientes,
                            oferecendo soluções de seguros eficientes e confiáveis.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow border-0">
                    <div class="card-body">
                        <i class="bi bi-eye fs-1 text-success"></i>
                        <h4 class="fw-bold mt-3">Visão</h4>
                        <p class="text-muted">
                            Ser referência no setor segurador,
                            destacando-se pela inovação e qualidade dos serviços.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow border-0">
                    <div class="card-body">
                        <i class="bi bi-gem fs-1 text-success"></i>
                        <h4 class="fw-bold mt-3">Valores</h4>
                        <p class="text-muted">
                            Ética, compromisso, transparência,
                            responsabilidade e foco no cliente.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DIFERENCIAIS -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold text-primary mb-4">Por que escolher a Global Seguro?</h2>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="p-4 bg-success text-white rounded shadow h-100">
                    <h5 class="fw-bold">Segurança</h5>
                    <p class="mb-0">Coberturas sólidas e confiáveis.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-primary text-white rounded shadow h-100">
                    <h5 class="fw-bold">Confiança</h5>
                    <p class="mb-0">Transparência em todos os processos.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-success text-white rounded shadow h-100">
                    <h5 class="fw-bold">Tecnologia</h5>
                    <p class="mb-0">Gestão digital dos seus seguros.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-primary text-white rounded shadow h-100">
                    <h5 class="fw-bold">Atendimento</h5>
                    <p class="mb-0">Suporte rápido e humanizado.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    @endsection