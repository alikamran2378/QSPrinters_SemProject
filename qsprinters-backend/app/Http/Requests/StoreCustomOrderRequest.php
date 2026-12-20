<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class StoreCustomOrderRequest extends FormRequest
{
    public const FILE_EXTENSIONS = [
        'pdf',
        'jpg',
        'jpeg',
        'png',
        'ai',
        'psd',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 1. Customer
            'full_name' => [
                'required',
                'string',
                'max:120',
            ],

            'email' => [
                'required',
                'email:rfc',
                'max:150',
            ],

            'phone' => [
                'required',
                'regex:/^[0-9+\-\s()]{7,15}$/',
            ],

            'company' => [
                'nullable',
                'string',
                'max:150',
            ],

            'city' => [
                'nullable',
                'required_if:delivery_method,Delivery',
                'string',
                'max:100',
            ],

            'address' => [
                'nullable',
                'required_if:delivery_method,Delivery',
                'string',
                'max:255',
            ],

            // 2. Product
            'category' => [
                'required',
                Rule::in([
                    'Boxes',
                    'Cake Bases',
                    'Paper Bags',
                    'Packaging',
                    'Custom Printing',
                    'Other',
                ]),
            ],

            'product_name' => [
                'required',
                'string',
                'max:150',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:10000000',
            ],

            'required_date' => [
                'required',
                'date',
                'after_or_equal:' . now()->startOfDay()->addDays(4)->toDateString(),
            ],

            // 3. Specifications
            'length' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100000',
            ],

            'width' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100000',
            ],

            'height' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100000',
            ],

            'unit' => [
                'nullable',
                Rule::in(['mm', 'cm', 'inch']),
            ],

            'material' => [
                'nullable',
                Rule::in([
                    'Cardboard',
                    'Kraft Paper',
                    'Art Card',
                    'Corrugated',
                    'Duplex',
                    'Other',
                ]),
            ],

            'thickness' => [
                'nullable',
                Rule::in([
                    'Standard',
                    '250 GSM',
                    '300 GSM',
                    '350 GSM',
                    'Custom',
                ]),
            ],

            // 4. Printing & finishing
            'printing' => [
                'nullable',
                Rule::in([
                    'No Printing',
                    'Single Color',
                    'Full Color',
                    'Custom Printing',
                ]),
            ],

            'sides' => [
                'nullable',
                Rule::in(['One Side', 'Both Sides']),
            ],

            'finishing' => [
                'nullable',
                'array',
                'max:1',
            ],

            'finishing.*' => [
                Rule::in([
                    'Matte',
                    'Glossy',
                    'Lamination',
                    'UV',
                    'Foiling',
                    'Embossing',
                    'Die Cutting',
                ]),
            ],

            // 5. Design
            'has_design' => [
                'nullable',
                Rule::in(['yes', 'no']),
            ],

            'design_file' => [
                'bail',
                'nullable',
                'file',
                'max:20480',

                function ($attribute, $value, $fail) {
                    if (!$value instanceof UploadedFile) {
                        return;
                    }

                    $ext = strtolower(
                        $value->getClientOriginalExtension()
                    );

                    if (!in_array($ext, self::FILE_EXTENSIONS, true)) {
                        $fail(
                            'Unsupported file type. Please upload a PDF, JPG, PNG, AI or PSD file.'
                        );
                    }
                },
            ],

            // 6. Notes
            'notes' => [
                'nullable',
                'string',
                'max:500',
            ],

            // 7. Delivery
            'delivery_method' => [
                'nullable',
                Rule::in(['Pickup', 'Delivery']),
            ],

            'delivery_city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'delivery_phone' => [
                'nullable',
                'required_if:delivery_method,Delivery',
                'string',
                'max:30',
            ],

            'delivery_notes' => [
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required_date.after_or_equal' =>
                'Please choose a date at least 4 days from today.',

            'city.required_if' =>
                'Please enter the city for delivery.',

            'address.required_if' =>
                'Please enter the full delivery address.',

            'finishing.max' =>
                'Please select only one finishing option.',

            'phone.regex' =>
                'Please enter a valid phone number.',

            'design_file.max' =>
                'The design file may not be larger than 20 MB.',
        ];
    }
}
