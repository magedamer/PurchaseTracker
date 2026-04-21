<x-app-layout>
    @push('head')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
        <style>
            .create-wrap * { font-family: 'DM Sans', sans-serif; box-sizing: border-box; }
            
            .create-wrap {
                max-width: 720px;
                margin: 0 auto;
                padding: 20px;
            }
            
            /* Modern Card Styling */
            .modern-card {
                background: #ffffff;
                border-radius: 28px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.03);
                overflow: hidden;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                border: 1px solid #f1f5f9;
            }
            
            .card-header {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                padding: 20px 28px;
                position: relative;
                overflow: hidden;
            }
            
            .card-header::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -20%;
                width: 200px;
                height: 200px;
                background: rgba(255, 255, 255, 0.03);
                border-radius: 50%;
                pointer-events: none;
            }
            
            .card-header h3 {
                font-size: 20px;
                font-weight: 700;
                color: #ffffff;
                margin: 0;
                letter-spacing: -0.02em;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .card-header h3 svg {
                width: 24px;
                height: 24px;
                stroke: #a855f7;
            }
            
            .card-body {
                padding: 32px 28px;
            }
            
            /* Form Group */
            .form-group {
                margin-bottom: 24px;
            }
            
            .form-label {
                display: block;
                font-size: 12px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #64748b;
                margin-bottom: 8px;
            }
            
            .form-label .required {
                color: #ef4444;
                margin-left: 3px;
            }
            
            .form-control {
                width: 100%;
                padding: 12px 16px;
                font-size: 14px;
                font-family: 'DM Sans', sans-serif;
                font-weight: 500;
                color: #1e293b;
                background: #ffffff;
                border: 1.5px solid #e2e8f0;
                border-radius: 16px;
                transition: all 0.2s ease;
                outline: none;
            }
            
            .form-control:hover {
                border-color: #cbd5e1;
                background-color: #fefefe;
            }
            
            .form-control:focus {
                border-color: #8b5cf6;
                box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
                background-color: #ffffff;
            }
            
            textarea.form-control {
                resize: vertical;
                min-height: 90px;
            }
            
            select.form-control {
                cursor: pointer;
                appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 14px center;
            }
            
            /* Grid Layout */
            .form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 24px;
            }
            
            @media (max-width: 640px) {
                .form-grid {
                    grid-template-columns: 1fr;
                    gap: 24px;
                }
            }
            
            /* Alert Messages */
            .alert {
                padding: 14px 18px;
                border-radius: 16px;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 13px;
                font-weight: 500;
                animation: slideDown 0.3s ease;
            }
            
            .alert-success {
                background: #ecfdf5;
                border: 1px solid #a7f3d0;
                color: #065f46;
            }
            
            .alert-error {
                background: #fef2f2;
                border: 1px solid #fecaca;
                color: #991b1b;
            }
            
            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Error message for individual fields */
            .field-error {
                font-size: 11px;
                font-weight: 600;
                color: #ef4444;
                margin-top: 6px;
                display: flex;
                align-items: center;
                gap: 4px;
            }
            
            /* Button Styles */
            .btn-group {
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                margin-top: 32px;
                padding-top: 16px;
                border-top: 1px solid #f1f5f9;
            }
            
            .btn-cancel {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 24px;
                background: #ffffff;
                color: #64748b;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none;
                border-radius: 40px;
                border: 1.5px solid #e2e8f0;
                transition: all 0.2s ease;
            }
            
            .btn-cancel:hover {
                background: #fef2f2;
                color: #dc2626;
                border-color: #fecaca;
                transform: translateY(-1px);
            }
            
            .btn-submit {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 28px;
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                color: #ffffff;
                font-size: 13px;
                font-weight: 700;
                border: none;
                border-radius: 40px;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            
            .btn-submit:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.3);
                background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            }
            
            /* Input with icon group */
            .input-icon-group {
                position: relative;
                display: flex;
                align-items: center;
            }
            
            .input-icon-group .currency-symbol {
                position: absolute;
                left: 14px;
                font-size: 14px;
                font-weight: 600;
                color: #94a3b8;
                pointer-events: none;
            }
            
            .input-icon-group .form-control {
                padding-left: 40px;
            }
            
            /* File input styling */
            input[type="file"].form-control {
                padding: 10px 12px;
                cursor: pointer;
            }
            
            input[type="file"].form-control::-webkit-file-upload-button {
                background: #f1f5f9;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 6px 16px;
                font-family: 'DM Sans', sans-serif;
                font-weight: 600;
                font-size: 12px;
                color: #475569;
                margin-right: 12px;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            
            input[type="file"].form-control::-webkit-file-upload-button:hover {
                background: #e2e8f0;
            }
            
            /* Helper text */
            .helper-text {
                font-size: 11px;
                color: #94a3b8;
                margin-top: 6px;
                display: flex;
                align-items: center;
                gap: 4px;
            }
            
            /* Responsive */
            @media (max-width: 640px) {
                .create-wrap { padding: 16px; }
                .card-body { padding: 24px 20px; }
                .card-header { padding: 16px 20px; }
                .btn-group { flex-direction: column-reverse; }
                .btn-cancel, .btn-submit { justify-content: center; }
            }
        </style>
    @endpush

    <x-slot name="header">
        <div class="create-wrap" style="padding: 0; max-width: none; margin: 0;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 10px; border-radius: 16px; display: flex;">
                    <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <h2 style="font-family:'DM Sans',sans-serif;font-size:22px;font-weight:800;color:#0f172a;margin:0;letter-spacing:-0.02em;">
                    {{ __('Add New Purchase') }}
                </h2>
            </div>
        </div>
    </x-slot>
    
    <div class="create-wrap">
        @if(session('success'))
            <div class="alert alert-success">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif
        
        <div class="modern-card">
            <div class="card-header">
                <h3>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    {{ __('Purchase Information') }}
                </h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('purchases.store') }}" enctype="multipart/form-data" id="purchase-form">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            {{ __('Item Name') }} <span class="required">*</span>
                        </label>
                        <input type="text" name="item_name" value="{{ old('item_name') }}" 
                               class="form-control" 
                               placeholder="{{ __('e.g., Groceries, Laptop, Coffee...') }}"
                               required autofocus>
                        @error('item_name')
                            <div class="field-error">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            {{ __('Category') }} <span class="required">*</span>
                        </label>
                        <select name="category_id" class="form-control" required>
                            <option value="">{{ __('Select Category') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->icon }} {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="field-error">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">
                                {{ __('Amount') }} ({{ $currencySymbol ?? 'EGP' }}) <span class="required">*</span>
                            </label>
                            <div class="input-icon-group">
                                <span class="currency-symbol">{{ $currencySymbol ?? 'EGP' }}</span>
                                <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" 
                                       class="form-control" 
                                       placeholder="0.00"
                                       min="1"
                                       required>
                            </div>
                            <div class="helper-text">
                                <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('Minimum amount is 1 EGP') }}
                            </div>
                            @error('amount')
                                <div class="field-error">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                {{ __('Quantity') }} <span class="required">*</span>
                            </label>
                            <input type="number" step="1" name="quantity" value="{{ old('quantity', 1) }}" 
                                   class="form-control" 
                                   placeholder="1"
                                   min="1"
                                   required>
                            <div class="helper-text">
                                <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('Minimum quantity is 1') }}
                            </div>
                            @error('quantity')
                                <div class="field-error">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">{{ __('Store Name') }}</label>
                        <input type="text" name="store_name" value="{{ old('store_name') }}" 
                               class="form-control" 
                               placeholder="{{ __('e.g., Carrefour, Amazon, Local Market...') }}">
                        @error('store_name')
                            <div class="field-error">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea name="description" rows="3" class="form-control" 
                                  placeholder="{{ __('Optional: Add any additional notes about this purchase...') }}">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="field-error">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">
                                {{ __('Purchase Date') }} <span class="required">*</span>
                            </label>
                            <input type="date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" 
                                   class="form-control" required>
                            @error('purchase_date')
                                <div class="field-error">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">{{ __('Payment Method') }}</label>
                            <select name="payment_method" class="form-control">
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>{{ __('Cash') }}</option>
                                <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>{{ __('Credit Card') }}</option>
                                <option value="debit_card" {{ old('payment_method') == 'debit_card' ? 'selected' : '' }}>{{ __('Debit Card') }}</option>
                                <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>{{ __('Online Payment') }}</option>
                            </select>
                            @error('payment_method')
                                <div class="field-error">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">{{ __('Receipt Image') }}</label>
                        <input type="file" name="receipt_image" accept="image/*" class="form-control">
                        <div class="helper-text">
                            <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ __('Accepted formats: JPG, PNG, GIF (Max 5MB)') }}
                        </div>
                        @error('receipt_image')
                            <div class="field-error">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="btn-group">
                        <a href="{{ route('purchases.index') }}" class="btn-cancel">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn-submit" id="submit-btn">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            {{ __('Save Purchase') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Client-side validation to ensure amount and quantity are at least 1
        document.getElementById('purchase-form').addEventListener('submit', function(e) {
            const amountInput = document.querySelector('input[name="amount"]');
            const quantityInput = document.querySelector('input[name="quantity"]');
            let isValid = true;
            
            // Clear previous custom errors
            document.querySelectorAll('.field-error.custom-error').forEach(el => el.remove());
            
            // Validate amount
            if (amountInput && amountInput.value) {
                const amount = parseFloat(amountInput.value);
                if (amount < 1) {
                    e.preventDefault();
                    isValid = false;
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'field-error custom-error';
                    errorDiv.style.marginTop = '6px';
                    errorDiv.innerHTML = '<svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> {{ __("Amount must be at least 1 EGP") }}';
                    amountInput.parentElement.parentElement.appendChild(errorDiv);
                    amountInput.focus();
                }
            }
            
            // Validate quantity
            if (quantityInput && quantityInput.value) {
                const quantity = parseFloat(quantityInput.value);
                if (quantity < 1) {
                    e.preventDefault();
                    isValid = false;
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'field-error custom-error';
                    errorDiv.style.marginTop = '6px';
                    errorDiv.innerHTML = '<svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> {{ __("Quantity must be at least 1") }}';
                    quantityInput.parentElement.appendChild(errorDiv);
                    if (isValid) quantityInput.focus();
                }
            }
        });
        
        // Real-time validation feedback
        const amountInput = document.querySelector('input[name="amount"]');
        const quantityInput = document.querySelector('input[name="quantity"]');
        
        if (amountInput) {
            amountInput.addEventListener('input', function() {
                if (this.value && parseFloat(this.value) < 1) {
                    this.style.borderColor = '#ef4444';
                } else {
                    this.style.borderColor = '#e2e8f0';
                }
            });
        }
        
        if (quantityInput) {
            quantityInput.addEventListener('input', function() {
                if (this.value && parseInt(this.value) < 1) {
                    this.style.borderColor = '#ef4444';
                } else {
                    this.style.borderColor = '#e2e8f0';
                }
            });
        }
    </script>
</x-app-layout>