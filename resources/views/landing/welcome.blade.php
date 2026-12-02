{{-- resources/views/landing/welcome.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="presentacion">
        <p class="kicker">Viaje de estudios · Edición oficial</p>
        <h1>La camiseta de nuestro viaje</h1>
        <p>
            Reserva tu camiseta oficial para el viaje de estudios. Elige la talla
            que mejor te encaje, selecciona tu color favorito y registra tu pedido
            en menos de un minuto desde el menú superior.
        </p>

        <div class="sello">
            Edición única
        </div>
    </section>

    <aside class="tablero">
        <h2>Cómo hacer tu encargo</h2>

        <ul class="carta">
            <li class="producto">
                <span class="codigo">1</span>
                <span class="nombre">
                    Consulta las tarifas
                    <span class="detalle-prenda">Revisa las tallas y colores disponibles</span>
                </span>
            </li>
            <li class="producto">
                <span class="codigo">2</span>
                <span class="nombre">
                    Rellena el formulario
                    <span class="detalle-prenda">Indica talla, color y cantidad deseada</span>
                </span>
            </li>
            <li class="producto">
                <span class="codigo">3</span>
                <span class="nombre">
                    Confirma tu pedido
                    <span class="detalle-prenda">Comprueba el resumen y el importe total</span>
                </span>
            </li>
        </ul>

        <p class="nota">
            * Un encargo por pedido. Utiliza la barra superior para navegar.
        </p>
    </aside>
@endsection
