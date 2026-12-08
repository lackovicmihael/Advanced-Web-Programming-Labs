// update this function in database/migrations/xxxx_create_projects_table.php

public function up(): void
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // voditelj
        $table->string('naziv');
        $table->text('opis');
        $table->decimal('cijena', 10, 2);
        $table->text('obavljeni_poslovi')->nullable();
        $table->date('datum_pocetka');
        $table->date('datum_zavrsetka');
        $table->timestamps();
    });
}