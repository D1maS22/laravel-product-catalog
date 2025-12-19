public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        // Додаємо колонку 'role', за замовчуванням 'user'
        $table->enum('role', ['user', 'admin'])->default('user')->after('email');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('role');
    });
}