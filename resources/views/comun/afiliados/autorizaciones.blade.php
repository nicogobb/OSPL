@extends('layouts.app')
@section('title', 'Autorizaciones — ' . $afiliado->APELLIDO_NOMBRE)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class="fa-solid fa-file-medical"></i> Autorizaciones — {{ $afiliado->APELLIDO_NOMBRE }}
    </h2>
    <a href="{{ route('comun.afiliados.show', $afiliado->CUIL_TITULAR) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAuts">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Prestación</th>
                    <th>Fecha orden</th>
                    <th>Cargado por</th>
                    <th>Estado</th>
                    <th>F. Autorizado</th>
                    <th>PDF</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($autorizaciones as $a)
                <tr>
                    <td>{{ $a->ID_DOCUMENTO }}</td>
                    <td>{{ $a->TITULO }}</td>
                    <td>{{ $a->FECHA_ORDEN }}</td>
                    <td>{{ $a->USERNAME }}</td>
                    <td>
                        @php $badge = match($a->ESTADO) {
                            'FINALIZADO','AUTORIZADO' => 'badge-success',
                            'RECHAZADO'               => 'badge-danger',
                            'INVALIDADA'              => 'badge-secondary',
                            default                   => 'badge-secondary',
                        }; @endphp
                        <span class="badge {{ $badge }}" title="{{ $a->MOTIVO_RECHAZO }}">
                            {{ $a->ESTADO }}
                        </span>
                    </td>
                    <td>
                        @if(in_array($a->ESTADO, ['FINALIZADO','AUTORIZADO']))
                            {{ $a->FECHA_AUTORIZADO ? \Carbon\Carbon::parse($a->FECHA_AUTORIZADO)->format('d/m/Y') : '—' }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if(in_array($a->ESTADO, ['FINALIZADO','AUTORIZADO'])
                            && !\App\Services\MailRouterService::esDestinoExterno($a->DESTINO))
                        <a href="{{ route('pdf.autorizacion', $a->ID_DOCUMENTO) }}" target="_blank"
                           class="btn btn-sm btn-success">
                            <i class="fa-solid fa-file-pdf"></i> PDF
                        </a>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($a->ESTADO === 'FINALIZADO' && $a->USERNAME === auth()->user()->username)
                        <a href="{{ route('comun.autorizaciones.invalidar', $a->ID_DOCUMENTO) }}"
                           class="btn btn-sm btn-outline-danger">
                            <i class="fa-solid fa-circle-xmark"></i> Invalidar
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-3">Sin autorizaciones registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaAuts', {order: [[0,'desc']]});</script>
@endpush
