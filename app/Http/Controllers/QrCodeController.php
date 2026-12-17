<?php

namespace App\Http\Controllers;

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public static function genererPourUtilisateur(User $user): array
    {
        $texte = json_encode([
            'telephone' => $user->telephone,
            'time' => now()->timestamp,
        ]);

        $writer = new Writer(new ImageRenderer(new RendererStyle(200), new SvgImageBackEnd));
        $svg = $writer->writeString($texte);

        return [
            'succes' => true,
            'image' => 'data:image/svg+xml;base64,'.base64_encode($svg),
        ];
    }

    public function monCode(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['succes' => false, 'message' => 'Non authentifié.'], 401);
        }

        return response()->json(self::genererPourUtilisateur($user));
    }

    public function verifier(Request $request): JsonResponse
    {
        $donnees = json_decode((string) $request->input('donnees'), true) ?? [];
        $telephone = $donnees['telephone'] ?? preg_replace('/\s+/', '', (string) $request->input('donnees'));
        $timestamp = (int) ($donnees['time'] ?? 0);

        if ($timestamp > 0 && (now()->timestamp - $timestamp) > 10) {
            return response()->json([
                'valide' => false,
                'message' => '⚠️ Ce QR Code a expiré (validité de 60 secondes dépassée). Demandez un nouveau code.',
            ], 422);
        }

        $destinataire = User::where('telephone', $telephone)->first();
        if (! $destinataire) {
            return response()->json([
                'valide' => false,
                'message' => 'Aucun compte Trans.Sn ne correspond à ce numéro ('.$telephone.').',
            ], 404);
        }

        return response()->json([
            'valide' => true,
            'message' => 'QR Code valide !',
            'destinataire' => [
                'id' => $destinataire->id,
                'nom' => $destinataire->nom,
                'prenom' => $destinataire->prenom,
                'telephone' => $destinataire->telephone,
                'role' => $destinataire->role,
            ],
        ]);
    }
}
