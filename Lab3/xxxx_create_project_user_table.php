// update this function in xxxx_create_project_user_table.php

public function up(): void
{
    Schema::create('project_user', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}