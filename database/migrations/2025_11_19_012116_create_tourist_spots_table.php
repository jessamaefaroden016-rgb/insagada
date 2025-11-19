public function up()
{
    Schema::create('tourist_spots', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->string('location');
        $table->string('image')->nullable(); // store image filename
        $table->timestamps();
    });
}
