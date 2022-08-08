<?php

use App\Models\Contract;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('currency_id')->constrained('currencies');
            $table->foreignId('invoice_default_currency')->constrained('currencies');
            $table->foreignId('supplier_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('companies');
            $table->foreignId('tax_id')->nullable()->default(null)->constrained('taxes');
            $table->unsignedInteger('item_price');
            $table->string('number')->nullable();
            $table->string('monetary_unit', 32)->nullable()->default(null);
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->unsignedTinyInteger('invoice_due_date')->nullable()->comment('Days from issue date');
            $table->string('default_item_text')->nullable();
            $table->unsignedTinyInteger('issuing_period')->default(Contract::ISSUING_PERIOD_MONTHLY);
            $table->unsignedTinyInteger('auto_issue')->default(Contract::AUTO_ISSUE_NO);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
