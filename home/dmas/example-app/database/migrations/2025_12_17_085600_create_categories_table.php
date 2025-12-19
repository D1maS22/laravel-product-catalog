public function up(): void
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');          // Назва категорії
        $table->string('slug')->unique(); // URL-адреса категорії
        $table->timestamps();
    });
}