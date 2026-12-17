<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'distributeur', 'client') NOT NULL DEFAULT 'client'");
        }

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('cree_par_id')
                ->nullable()
                ->after('role')
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::create('demandes_credit', function (Blueprint $table) {
            $table->id();

            $table->foreignId('demandeur_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('destinataire_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('montant', 15, 2);

            $table->enum('statut', [
                'en_attente',
                'validee',
                'refusee',
            ])->default('en_attente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_credit');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cree_par_id']);
            $table->dropColumn('cree_par_id');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('distributeur', 'client') NOT NULL DEFAULT 'client'");
        }
    }
};
