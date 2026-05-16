<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">

        <a href="{{ route('seguro') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('seguro') ? 'active' : '' }}">Seguros</a>

        |

        <a href="{{ route('pagamentos') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('pagamentos') ? 'active' : '' }}">Pagamento de seguro</a>
            |
        <a href="{{ route('coberturas') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('coberturas') ? 'active' : '' }}">Coberturas</a>


        |

        <a href="{{ route('cadastro_seguro') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('cadastro_seguro') ? 'active' : '' }}">Cadastrar
            Seguros</a>
        |

        <a href="{{ route('cadastro_cobertura') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('cadastro_cobertura') ? 'active' : '' }}">Cadastrar
            Coberturas </a>

      
        @if ($seguro ?? false)
          |
            <a href="#"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm active">Editar
            Seguro </a>
            
        @endif

        @if ($cobertura ?? false)
          |
            <a href="#"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm active">Editar
            Coberturas </a>
        @endif
        

    </nav>
</section>
