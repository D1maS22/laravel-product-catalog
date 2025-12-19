public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        // Зв'язок з категорією (якщо видалити категорію -> видаляться товари)
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->text('description');
        $table->decimal('price', 10, 2); // Ціна (10 цифр, 2 після коми)
        $table->string('image_path')->nullable(); // Шлях до картинки (може бути пустим)
        $table->timestamps();
    });
}