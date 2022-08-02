<?php

use App\Models\Invoice;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('companies');
            $table->foreignId('currency_id')->constrained('currencies');
            $table->unsignedTinyInteger('type')->default(Invoice::TYPE_PROFORMA);
            $table->string('batch');
            $table->string('number');
            $table->date('due_date');
            $table->bigInteger('total');
            $table->bigInteger('total_items_tax_inc');
            $table->bigInteger('total_items_tax_exc');
            $table->bigInteger('total_tax_inc');
            $table->bigInteger('total_tax_exc');
            $table->unsignedTinyInteger('status')->default(Invoice::STATUS_CREATED);
            $table->string('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};
