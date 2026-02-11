<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * App\Models\Quote
 *
 * @property int $id
 * @property string $quote_id
 * @property int $client_id
 * @property string $quote_date
 * @property string $due_date
 * @property float|null $amount
 * @property float|null $final_amount
 * @property int $discount_type
 * @property float $discount
 * @property string|null $note
 * @property string|null $term
 * @property int|null $template_id
 * @property int $recurring
 * @property int $status
 * @property int|null $discount_before_tax
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\AdminPayment[] $AdminPayment
 * @property-read int|null $admin_payment_count
 * @property-read \App\Models\Client $client
 * @property-read string $status_label
 * @property-read \App\Models\InvoiceSetting|null $invoiceTemplate
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Payment[] $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\QuoteItem[] $quoteItems
 * @property-read int|null $quote_items_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Quote newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Quote newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Quote query()
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereDiscountType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereFinalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereQuoteDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereQuoteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereRecurring($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereDiscountBeforeTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereTemplateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereTerm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Quote whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
 
class Quote extends Model
{
    use HasFactory;

    const SELECT_DISCOUNT_TYPE = 0;

    const FIXED = 1;

    const PERCENTAGE = 2;

    const DISCOUNT_TYPE = [
        self::SELECT_DISCOUNT_TYPE => 'Select Discount Type',
        self::FIXED => 'Fixed',
        self::PERCENTAGE => 'Percentage',
    ];

    const DRAFT = 0;
const PENDING = 1;        // Client created
const APPROVED = 2;       // Admin approved (Dispatch admin sees)
const DISPATCHED = 3;     // Dispatch admin converted to invoice
  // Visible to Dispatch Admin

 const STATUS_ARR = [
    self::DRAFT => 'Draft',
    self::PENDING => 'Pending',
    self::APPROVED => 'Approved',
    self::DISPATCHED => 'Dispatched',
];



    const MONTHLY = 1;

    const QUARTERLY = 2;

    const SEMIANNUALLY = 3;

    const ANNUALLY = 4;

    const RECURRING_ARR = [
        self::MONTHLY => 'Monthly',
        self::QUARTERLY => 'Quarterly',
        self::SEMIANNUALLY => 'Semi Annually',
        self::ANNUALLY => 'Annually',
    ];

    protected $with = ['quoteItems.product'];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'client_id' => 'required',
        'quote_id' => 'required|unique:quotes,quote_id',
        'quote_date' => 'required',
        'due_date' => 'required',
    ];

    public static $messages = [
        'client_id.required' => 'The Client field is required.',
        'quote_date.required' => 'The Quote date field is required.',
        'due_date' => 'The Quote Due date field is required.',
    ];

    public $table = 'quotes';

    public $appends = ['status_label'];
protected static function booted()
{
    static::creating(function ($quote) {
        if (is_null($quote->status)) {
            $quote->status = self::PENDING; // client create → pending
        }
    });
}

    public $fillable = [
        'client_id',
        'quote_date',
        'due_date',
        'quote_id',
        'amount',
        'discount_type',
        'discount',
        'final_amount',
        'note',
        'term',
        'template_id',
        'status',
        'discount_before_tax'
    ];

    protected $casts = [
        'client_id' => 'integer',
        'quote_date' => 'date',
        'due_date' => 'date',
        'quote_id' => 'string',
        'amount' => 'double',
        'discount_type' => 'integer',
        'discount' => 'double',
        'final_amount' => 'double',
        'note' => 'string',
        'term' => 'string',
        'template_id' => 'integer',
        'status' => 'integer',
        'recurring' => 'integer',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_ARR[$this->status];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    public function quoteItems(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public static function generateUniqueQuoteId(): string
    {
        $quoteId = mb_strtoupper(Str::random(6));
        while (true) {
            $isExist = self::whereQuoteId($quoteId)->exists();
            if ($isExist) {
                self::generateUniqueQuoteId();
            }
            break;
        }

        return $quoteId;
    }

    public function invoiceTemplate(): BelongsTo
    {
        return $this->belongsTo(InvoiceSetting::class, 'template_id', 'id');
    }

    public function qouteTaxes(): BelongsToMany
    {
        return $this->belongsToMany(Tax::class, 'quote_taxes');
    }

    public function setQuoteDateAttribute($value)
    {
        $dateFormat = currentDateFormat();

        try {
            if (Carbon::hasFormat($value, 'Y-m-d')) {
                $this->attributes['quote_date'] = $value;
            } else {

                $this->attributes['quote_date'] = Carbon::createFromFormat(
                    $dateFormat,
                    $value
                )->format('Y-m-d');
            }
        } catch (\Exception $e) {
            $this->attributes['quote_date'] = null;
        }
    }

    public function setDueDateAttribute($value)
    {
        $dateFormat = currentDateFormat();

        try {
            if (Carbon::hasFormat($value, 'Y-m-d')) {
                $this->attributes['due_date'] = $value;
            } else {

                $this->attributes['due_date'] = Carbon::createFromFormat(
                    $dateFormat,
                    $value
                )->format('Y-m-d');
            }
        } catch (\Exception $e) {
            $this->attributes['due_date'] = null;
        }
    }
}
