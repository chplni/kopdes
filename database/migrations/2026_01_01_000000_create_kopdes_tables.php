<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin','petugas'])->default('petugas');
                $table->string('unit')->nullable();
            }
        });

        foreach (config('kopdes.units') as $u) {
            foreach ($u['tables'] as $name => $c) {
                Schema::create($name, function (Blueprint $table) use ($c) {
                    $table->id();
                    foreach ($c['fields'] as $f => $ty) match (true) {
                        str_starts_with($ty,'fk:') => $table->foreignId($f)->constrained(substr($ty,3))->cascadeOnDelete(),
                        $ty==='s' => $table->string($f),
                        $ty==='t' => $table->text($f)->nullable(),
                        $ty==='i' => $table->integer($f)->default(0),
                        $ty==='d' => $table->decimal($f,15,2)->default(0),
                        $ty==='date' => $table->date($f)->nullable(),
                        $ty==='img' => $table->string($f)->nullable(),
                    };
                    $table->timestamps();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (config('kopdes.units') as $u) {
            foreach ($u['tables'] as $name => $c) {
                Schema::dropIfExists($name);
            }
        }
    }
};