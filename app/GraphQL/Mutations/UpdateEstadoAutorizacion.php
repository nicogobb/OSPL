<?php

namespace App\GraphQL\Mutations;

use App\Models\Autorizacion;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UpdateEstadoAutorizacion
{
    public function __invoke(mixed $root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): array
    {
        $estadosValidos = ['FINALIZADO', 'RECHAZADO', 'INVALIDADA', 'pendiente'];

        if (! in_array($args['ESTADO'], $estadosValidos)) {
            return [
                'success' => false,
                'autorizacion' => null,
                'message' => "Estado inválido. Valores permitidos: " . implode(', ', $estadosValidos),
            ];
        }

        $autorizacion = Autorizacion::find($args['ID_DOCUMENTO']);

        if (! $autorizacion) {
            return [
                'success' => false,
                'autorizacion' => null,
                'message' => "Autorización #{$args['ID_DOCUMENTO']} no encontrada.",
            ];
        }

        $autorizacion->ESTADO = $args['ESTADO'];

        if (in_array($args['ESTADO'], ['RECHAZADO', 'INVALIDADA']) && isset($args['MOTIVO_RECHAZO'])) {
            $autorizacion->MOTIVO_RECHAZO = $args['MOTIVO_RECHAZO'];
        }

        if (isset($args['AUDITOR'])) {
            $autorizacion->AUDITOR = $args['AUDITOR'];
        }

        if ($args['ESTADO'] === 'FINALIZADO') {
            $autorizacion->FECHA_AUTORIZADO = now()->format('Y-m-d H:i:s');
        }

        $autorizacion->save();

        return [
            'success' => true,
            'autorizacion' => $autorizacion,
            'message' => "Estado actualizado a '{$args['ESTADO']}' correctamente.",
        ];
    }
}
