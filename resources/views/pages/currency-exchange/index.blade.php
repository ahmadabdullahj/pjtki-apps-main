<x-app-layout title="Penukaran Mata Uang">
    <div class="container mx-auto">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-6 md:p-8 text-white mb-8 relative overflow-hidden">
            <div class="relative z-10 max-w-2xl">
                <h1 class="text-2xl md:text-4xl font-bold mb-3 md:mb-4">Transfer & Tukar Mata Uang Global</h1>
                <p class="text-blue-100 text-base md:text-lg mb-4 md:mb-6">Kirim uang ke 100+ negara dengan kurs kompetitif dan biaya rendah</p>
                <div class="flex flex-wrap gap-2 md:gap-3">
                   <div class="flex flex-wrap gap-3">
                        <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                            <i class="fas fa-bolt text-yellow-300 mr-2"></i>
                            <span class="text-sm">Transfer Instan</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                            <i class="fas fa-lock text-green-300 mr-2"></i>
                            <span class="text-sm">100% Aman</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                            <i class="fas fa-percent text-purple-300 mr-2"></i>
                            <span class="text-sm">Biaya Rendah</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute -right-20 -bottom-20 opacity-10">
                <i class="fas fa-globe text-[200px] md:text-[300px]"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 md:p-8">
            <!-- Single Transfer Card -->
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-arrow-right-arrow-left text-blue-600 mr-3"></i>
                Penukaran Mata Uang
            </h2>
            
            <div class="space-y-6">
                <div class="lg:grid lg:grid-cols-2 gap-6 space-y-6 lg:space-y-0">
                    <!-- Kamu Mengirim Section -->
                    <div>
                        <label class="block font-medium text-gray-700 mb-2">Kamu mengirim</label>
                        <div class="flex items-center justify-between">
                            <div class="relative w-48">
                                <button type="button" class="currency-selector flex items-center justify-between w-full lg:bg-gray-50 hover:bg-gray-200 lg:border border-gray-200 rounded-xl lg:p-3 transition-colors focus:outline-none" onclick="toggleCurrencyDropdown('send')">
                                    <div class="flex items-center">
                                        <span class="text-lg font-medium text-gray-700 w-12" id="sendCurrencyCode">IDR</span>
                                        <img id="sendFlag" src="https://flagcdn.com/w80/id.png" class="w-6 h-6 rounded-full object-cover mr-2">
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-500"></i>
                                </button>
                                <div id="sendCurrencyDropdown" class="hidden absolute z-10 mt-1 w-72 bg-white rounded-lg shadow-lg border border-gray-200 max-h-60 overflow-y-auto">
                                    <div class="p-2 sticky top-0 bg-white">
                                        <input type="text" placeholder="Cari negara..." class="search-currency w-full px-3 py-2 border border-gray-200 rounded-md mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500" data-target="sendCurrencyList">
                                    </div>
                                    <ul id="sendCurrencyList" class="currency-list pb-2">
                                        <!-- Populated by JavaScript -->
                                    </ul>
                                </div>
                            </div>
                            <div class="relative w-full ml-4">
                                <input type="text" id="sendAmount" class="w-full text-2xl font-bold text-gray-800 py-2 px-1 border-b border-gray-300 focus:outline-none" value="10,000,000">
                                <button class="absolute right-0 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors" onclick="document.getElementById('sendAmount').value = ''">
                                    <i class="fas fa-times-circle text-xl"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Penerima Mendapat Section -->
                    <div>
                        <label class="block font-medium text-gray-700 mb-2">Penerima mendapat</label>
                        <div class="flex items-center justify-between">
                            <div class="relative w-48">
                                <button type="button" class="currency-selector flex items-center justify-between w-full lg:bg-gray-50 hover:bg-gray-200 lg:border border-gray-200 rounded-xl lg:p-3 transition-colors focus:outline-none" onclick="toggleCurrencyDropdown('receive')">
                                    <div class="flex items-center">
                                        <span class="text-lg font-medium text-gray-700 w-12" id="receiveCurrencyCode">USD</span>
                                        <img id="receiveFlag" src="https://flagcdn.com/w80/us.png" class="w-6 h-6 rounded-full object-cover mr-2">
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-500"></i>
                                </button>
                                <div id="receiveCurrencyDropdown" class="hidden absolute z-10 mt-1 w-80 bg-white rounded-lg shadow-lg border border-gray-200 max-h-60 overflow-y-auto">
                                    <div class="p-2 sticky top-0 bg-white">
                                        <input type="text" placeholder="Cari negara..." class="search-currency w-full px-3 py-2 border border-gray-200 rounded-md mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500" data-target="receiveCurrencyList">
                                    </div>
                                    <ul id="receiveCurrencyList" class="currency-list pb-2">
                                        <!-- Populated by JavaScript -->
                                    </ul>
                                </div>
                            </div>
                            <div class="relative w-full ml-4">
                                <input type="text" id="receiveAmount" class="w-full text-2xl font-bold text-gray-800 py-2 px-1 border-b border-gray-300 focus:outline-none" value="650.00">
                                <button class="absolute right-0 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors" onclick="document.getElementById('receiveAmount').value = ''">
                                    <i class="fas fa-times-circle text-xl"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Exchange Rate Info -->
                <div class="bg-gray-50 rounded-xl p-3 md:p-4 w-full mx-auto border border-gray-100">
                    <!-- Biaya transfer -->
                    <div class="flex flex-wrap justify-between items-center mb-3 py-1">
                        <div class="flex items-center">
                            <div class="bg-gray-200 text-xs rounded-full w-6 h-6 flex items-center justify-center mr-2">
                                <i class="fas fa-minus text-gray-600"></i>
                            </div>
                            <span class="text-sm sm:text-base text-gray-600">Biaya transfer</span>
                        </div>
                        <span id="transferFee" class="text-sm sm:text-base font-medium text-gray-700">IDR 83,000</span>
                    </div>
                    
                    <!-- Jumlah yang dikonversi -->
                    <div class="flex flex-wrap justify-between items-center mb-3 py-1">
                        <div class="flex items-center">
                            <div class="bg-gray-200 text-xs rounded-full w-6 h-6 flex items-center justify-center mr-2">
                                <i class="fas fa-equals text-gray-600"></i>
                            </div>
                            <span class="text-sm sm:text-base text-gray-600">Jumlah yang dikonversi</span>
                        </div>
                        <span id="convertedAmount" class="text-sm sm:text-base font-medium text-gray-700">IDR 9,917,000</span>
                    </div>
                    
                    <!-- Kurs -->
                    <div class="flex flex-wrap justify-between items-center py-1">
                        <div class="flex items-center">
                            <div class="bg-gray-200 text-xs rounded-full w-6 h-6 flex items-center justify-center mr-2">
                                <i class="fas fa-divide text-gray-600"></i>
                            </div>
                            <span class="text-sm sm:text-base text-gray-600">Kurs</span>
                        </div>
                        <div class="text-sm sm:text-base font-medium text-gray-700 flex items-center flex-wrap">
                            <span>
                                <span id="receiveCurrencyCodeDisplay">USD</span> 1 = 
                                <span id="sendCurrencyCodeDisplay">IDR</span> <span id="exchangeRateValue">15,384.62</span>
                            </span>
                            <span id="rateTrend" class="ml-2 text-green-500"><i class="fas fa-caret-up"></i> 0.2%</span>
                        </div>
                    </div>
                </div>


                <!-- Delivery Time Alert -->
                <div class="flex items-center p-4 text-sm text-blue-800 rounded-lg bg-blue-50" role="alert">
                    <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                    </svg>
                    <span class="sr-only">Info</span>
                    <div>
                        <span id="deliveryTime">Uangmu akan sampai dalam <span class="font-medium">2 jam</span></span>
                        <div class="text-xs mt-1 text-blue-700">Kurs terkunci selama <span id="rateLockTime">15:00</span> menit</div>
                    </div>
                </div>
                
                <!-- Recipient Address Section (hidden initially) -->
                <div id="recipientSection" class="hidden">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Penerima <span class="text-red-500">*</span></label>
                        <input type="text" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium" placeholder="Alamat lengkap">
                        <div id="countryHint" class="bg-blue-50 text-blue-800 p-3 mt-2 rounded-xl text-sm hidden">
                            Alamat harus berada di <span id="recipientCountryName">United States</span>.
                        </div>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kota <span class="text-red-500">*</span></label>
                            <input type="text" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium" placeholder="Kota">
                        </div>
                        
                        <!-- Bank Penerima Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bank <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium appearance-none">
                                    <option>Pilih Bank</option>
                                    <option>Bank of America</option>
                                    <option>Chase</option>
                                    <option>Wells Fargo</option>
                                    <option>Citibank</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4">
                                    <i class="fas fa-chevron-down text-gray-500 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kode Sortir Bank <span class="text-red-500">*</span></label>
                            <input type="text" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium" placeholder="Kode Sortir Bank">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor rekening <span class="text-red-500">*</span></label>
                            <input type="text" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium" placeholder="Nomor rekening">
                        </div>

                        <div id="ibanField" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">IBAN (International Bank Account Number) <span class="text-red-500">*</span></label>
                            <input type="text" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium" placeholder="Contoh: GB29NWBK60161331926819">
                        </div>
                    </div>
                </div>
                
                <!-- Button -->
                <button id="continueButton" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-4 px-6 rounded-xl transition-colors shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Lanjutkan
                </button>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sample currency data with country codes and flags
            const currencies = [
                { code: 'IDR', name: 'Indonesian Rupiah', country: 'Indonesia', countryCode: 'id' },
                { code: 'GBP', name: 'British Pound', country: 'United Kingdom', countryCode: 'gb' },
                { code: 'USD', name: 'US Dollar', country: 'United States', countryCode: 'us' },
                { code: 'EUR', name: 'Euro', country: 'European Union', countryCode: 'eu' },
                { code: 'SGD', name: 'Singapore Dollar', country: 'Singapore', countryCode: 'sg' },
                { code: 'AUD', name: 'Australian Dollar', country: 'Australia', countryCode: 'au' },
                { code: 'JPY', name: 'Japanese Yen', country: 'Japan', countryCode: 'jp' },
                { code: 'MYR', name: 'Malaysian Ringgit', country: 'Malaysia', countryCode: 'my' },
                { code: 'THB', name: 'Thai Baht', country: 'Thailand', countryCode: 'th' },
                { code: 'CNY', name: 'Chinese Yuan', country: 'China', countryCode: 'cn' },
                { code: 'KRW', name: 'South Korean Won', country: 'South Korea', countryCode: 'kr' },
                { code: 'INR', name: 'Indian Rupee', country: 'India', countryCode: 'in' },
                { code: 'CAD', name: 'Canadian Dollar', country: 'Canada', countryCode: 'ca' },
                { code: 'NZD', name: 'New Zealand Dollar', country: 'New Zealand', countryCode: 'nz' },
                { code: 'AED', name: 'UAE Dirham', country: 'United Arab Emirates', countryCode: 'ae' },
                { code: 'SAR', name: 'Saudi Riyal', country: 'Saudi Arabia', countryCode: 'sa' },
                { code: 'CHF', name: 'Swiss Franc', country: 'Switzerland', countryCode: 'ch' },
                { code: 'HKD', name: 'Hong Kong Dollar', country: 'Hong Kong', countryCode: 'hk' },
                { code: 'PHP', name: 'Philippine Peso', country: 'Philippines', countryCode: 'ph' },
                { code: 'VND', name: 'Vietnamese Dong', country: 'Vietnam', countryCode: 'vn' }
            ];

            // More comprehensive exchange rates with realistic values
            const exchangeRates = {
                'IDR_GBP': 0.000044,
                'GBP_IDR': 22514.06,
                'IDR_USD': 0.000065,
                'USD_IDR': 15384.62,
                'IDR_EUR': 0.000059,
                'EUR_IDR': 16949.15,
                'IDR_SGD': 0.000088,
                'SGD_IDR': 11363.64,
                'IDR_JPY': 0.0098,
                'JPY_IDR': 102.04,
                'IDR_AUD': 0.000096,
                'AUD_IDR': 10416.67,
                'GBP_USD': 1.38,
                'USD_GBP': 0.72,
                'EUR_USD': 1.10,
                'USD_EUR': 0.91,
                'GBP_EUR': 1.17,
                'EUR_GBP': 0.85,
                'USD_SGD': 1.35,
                'SGD_USD': 0.74,
                'USD_JPY': 150.25,
                'JPY_USD': 0.0067,
                'USD_AUD': 1.52,
                'AUD_USD': 0.66
            };

            // Transfer fees based on currency pairs (simplified)
            const transferFees = {
                'IDR': 83000,
                'USD': 5.50,
                'GBP': 4.00,
                'EUR': 5.00,
                'SGD': 7.00,
                'AUD': 6.50,
                'JPY': 600
            };

            // Delivery times based on currency pairs (in hours)
            const deliveryTimes = {
                'IDR_USD': 2,
                'IDR_GBP': 4,
                'IDR_EUR': 3,
                'IDR_SGD': 1,
                'IDR_JPY': 2,
                'IDR_AUD': 3,
                'USD_IDR': 1,
                'GBP_IDR': 2,
                'EUR_IDR': 2,
                'SGD_IDR': 1,
                'JPY_IDR': 1,
                'AUD_IDR': 2
            };

            // Rate trends (randomized for demo)
            const rateTrends = {
                'IDR_USD': { direction: 'up', percentage: 0.2 },
                'IDR_GBP': { direction: 'down', percentage: 0.1 },
                'IDR_EUR': { direction: 'up', percentage: 0.15 },
                'IDR_SGD': { direction: 'down', percentage: 0.05 },
                'IDR_JPY': { direction: 'up', percentage: 0.3 },
                'IDR_AUD': { direction: 'down', percentage: 0.25 }
            };

            // Populate currency dropdowns
            function populateCurrencyDropdown(listId, currencies) {
                const list = document.getElementById(listId);
                list.innerHTML = '';
                
                currencies.forEach(currency => {
                    const li = document.createElement('li');
                    li.className = 'flex items-center px-4 py-2 hover:bg-gray-100 cursor-pointer';
                    li.innerHTML = `
                        <span class="text-gray-700 font-medium w-12 mr-3">${currency.code}</span>
                        <img src="https://flagcdn.com/w80/${currency.countryCode}.png" class="w-6 h-6 rounded-full object-cover mr-3">
                        <span class="text-gray-600">${currency.country}</span>
                    `;
                    li.addEventListener('click', function() {
                        if (listId === 'sendCurrencyList') {
                            document.getElementById('sendCurrencyCode').textContent = currency.code;
                            document.getElementById('sendFlag').src = `https://flagcdn.com/w80/${currency.countryCode}.png`;
                            document.getElementById('sendCurrencyCodeDisplay').textContent = currency.code;
                        } else {
                            document.getElementById('receiveCurrencyCode').textContent = currency.code;
                            document.getElementById('receiveFlag').src = `https://flagcdn.com/w80/${currency.countryCode}.png`;
                            document.getElementById('receiveCurrencyCodeDisplay').textContent = currency.code;
                            document.getElementById('recipientCountryName').textContent = currency.country;
                            
                            // Show recipient section when receive currency is selected
                            document.getElementById('recipientSection').classList.remove('hidden');
                            document.getElementById('countryHint').classList.remove('hidden');
                        }
                        document.getElementById(`${listId.replace('List', 'Dropdown')}`).classList.add('hidden');

                        const ibanCountries = ['AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IS', 'IE', 'IT', 'LV', 'LT', 'LU', 'MT', 'NL', 'NO', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE', 'CH', 'GB'];
                        const ibanField = document.getElementById('ibanField');
                        
                        if (ibanCountries.includes(currency.countryCode.toUpperCase())) {
                            ibanField.classList.remove('hidden');
                        } else {
                            ibanField.classList.add('hidden');
                        }

                        calculateExchange();
                        updateTransferInfo();
                    });
                    list.appendChild(li);
                });
            }

            // Initialize dropdowns
            populateCurrencyDropdown('sendCurrencyList', currencies);
            populateCurrencyDropdown('receiveCurrencyList', currencies);

            // Search functionality
            document.querySelectorAll('.search-currency').forEach(input => {
                input.addEventListener('input', function() {
                    const target = this.getAttribute('data-target');
                    const searchTerm = this.value.toLowerCase();
                    const items = document.getElementById(target).querySelectorAll('li');
                    
                    items.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });

            // Toggle dropdown
            window.toggleCurrencyDropdown = function(type) {
                const dropdown = document.getElementById(`${type}CurrencyDropdown`);
                const isHidden = dropdown.classList.contains('hidden');
                
                // Close all dropdowns first
                document.querySelectorAll('[id$="CurrencyDropdown"]').forEach(d => d.classList.add('hidden'));
                
                if (isHidden) {
                    dropdown.classList.remove('hidden');
                }
            };

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.currency-selector') && !e.target.closest('[id$="CurrencyDropdown"]')) {
                    document.querySelectorAll('[id$="CurrencyDropdown"]').forEach(d => d.classList.add('hidden'));
                }
            });

            // Calculate exchange rate and amounts
            function calculateExchange() {
                const sendCurrency = document.getElementById('sendCurrencyCode').textContent;
                const receiveCurrency = document.getElementById('receiveCurrencyCode').textContent;
                const sendInput = document.getElementById('sendAmount');
                const receiveInput = document.getElementById('receiveAmount');
                
                const rateKey = `${sendCurrency}_${receiveCurrency}`;
                const reverseRateKey = `${receiveCurrency}_${sendCurrency}`;
                
                if (exchangeRates[rateKey]) {
                    // Update displayed exchange rate
                    const rateValue = exchangeRates[rateKey];
                    document.getElementById('exchangeRateValue').textContent = 
                        rateValue.toLocaleString('en-US', { maximumFractionDigits: 6 });
                    
                    // Update rate trend indicator
                    updateRateTrend(rateKey);
                    
                    // Remove commas for calculation
                    const sendValue = parseFloat(sendInput.value.replace(/,/g, ''));
                    if (!isNaN(sendValue)) {
                        // Apply conversion rate
                        const convertedValue = (sendValue * rateValue).toFixed(2);
                        receiveInput.value = formatNumber(convertedValue, receiveCurrency);
                    }
                } else if (exchangeRates[reverseRateKey]) {
                    // Update displayed exchange rate
                    const reverseRate = 1 / exchangeRates[reverseRateKey];
                    document.getElementById('exchangeRateValue').textContent = 
                        reverseRate.toLocaleString('en-US', { maximumFractionDigits: 6 });
                    
                    // Update rate trend indicator
                    updateRateTrend(reverseRateKey, true);
                    
                    const sendValue = parseFloat(sendInput.value.replace(/,/g, ''));
                    if (!isNaN(sendValue)) {
                        // Apply conversion rate
                        const convertedValue = (sendValue / exchangeRates[reverseRateKey]).toFixed(2);
                        receiveInput.value = formatNumber(convertedValue, receiveCurrency);
                    }
                }
            }

            // Update rate trend indicator
            function updateRateTrend(rateKey, isReverse = false) {
                const trendElement = document.getElementById('rateTrend');
                const trendData = rateTrends[rateKey];
                
                if (trendData) {
                    let direction = trendData.direction;
                    let percentage = trendData.percentage;
                    
                    if (isReverse) {
                        // Invert the trend for reverse rates
                        direction = direction === 'up' ? 'down' : 'up';
                    }
                    
                    trendElement.innerHTML = direction === 'up' 
                        ? `<i class="fas fa-caret-up"></i> ${percentage}%` 
                        : `<i class="fas fa-caret-down"></i> ${percentage}%`;
                    
                    trendElement.className = `ml-2 ${direction === 'up' ? 'text-green-500' : 'text-red-500'}`;
                    trendElement.style.display = 'inline';
                } else {
                    trendElement.style.display = 'none';
                }
            }

            // Update transfer fee and delivery time
            function updateTransferInfo() {
                const sendCurrency = document.getElementById('sendCurrencyCode').textContent;
                const receiveCurrency = document.getElementById('receiveCurrencyCode').textContent;
                const sendInput = document.getElementById('sendAmount');
                
                // Update transfer fee
                const fee = transferFees[sendCurrency] || 0;
                document.getElementById('transferFee').textContent = 
                    sendCurrency === 'IDR' 
                    ? `IDR ${formatNumber(fee)}` 
                    : `${sendCurrency} ${formatNumber(fee)}`;
                
                // Update converted amount
                const sendValue = parseFloat(sendInput.value.replace(/,/g, '')) || 0;
                const convertedAmount = sendValue - (sendCurrency === 'IDR' ? fee : fee * getExchangeRate(sendCurrency, 'IDR'));
                document.getElementById('convertedAmount').textContent = 
                    `${sendCurrency} ${formatNumber(convertedAmount > 0 ? convertedAmount : 0)}`;
                
                // Update delivery time
                const deliveryKey = `${sendCurrency}_${receiveCurrency}`;
                const time = deliveryTimes[deliveryKey] || 24; // default to 24 hours if not found
                document.getElementById('deliveryTime').innerHTML = 
                    `Uangmu akan sampai dalam <span class="font-medium">${time} ${time === 1 ? 'jam' : 'jam'}</span>`;
                
                // Update rate lock timer
                updateRateLockTimer();
            }

            // Helper function to get exchange rate
            function getExchangeRate(from, to) {
                const rateKey = `${from}_${to}`;
                const reverseRateKey = `${to}_${from}`;
                
                if (exchangeRates[rateKey]) {
                    return exchangeRates[rateKey];
                } else if (exchangeRates[reverseRateKey]) {
                    return 1 / exchangeRates[reverseRateKey];
                }
                return 1; // fallback
            }

            // Format number with commas
            function formatNumber(number, currency = '') {
                if (currency === 'IDR' || currency === 'JPY' || currency === 'KRW' || currency === 'VND') {
                    // No decimal places for these currencies
                    return Math.floor(number).toLocaleString('en-US');
                }
                return parseFloat(number).toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });
            }

            // Format input with commas
            function formatNumberInput(input, currency = '') {
                let value = input.value.replace(/,/g, '');
                if (value === '') {
                    input.value = '';
                    calculateExchange();
                    return;
                }
                
                const number = parseFloat(value);
                if (!isNaN(number)) {
                    input.value = formatNumber(number, currency);
                    calculateExchange();
                    updateTransferInfo();
                }
            }

            // Update rate lock timer
            function updateRateLockTimer() {
                let minutes = 15;
                let seconds = 0;
                
                const timerElement = document.getElementById('rateLockTime');
                timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                
                // Start countdown
                const timer = setInterval(() => {
                    if (seconds === 0) {
                        if (minutes === 0) {
                            clearInterval(timer);
                            timerElement.textContent = "00:00";
                            return;
                        }
                        minutes--;
                        seconds = 59;
                    } else {
                        seconds--;
                    }
                    timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                }, 1000);
            }

            // Event listeners for amount inputs
            document.getElementById('sendAmount').addEventListener('input', function() {
                const sendCurrency = document.getElementById('sendCurrencyCode').textContent;
                formatNumberInput(this, sendCurrency);
            });
            
            document.getElementById('receiveAmount').addEventListener('input', function() {
                const receiveCurrency = document.getElementById('receiveCurrencyCode').textContent;
                formatNumberInput(this, receiveCurrency);
            });

            // Continue button functionality
            document.getElementById('continueButton').addEventListener('click', function() {
                const receiveCurrency = document.getElementById('receiveCurrencyCode').textContent;
                if (receiveCurrency && receiveCurrency !== 'Pilih') {
                    document.getElementById('recipientSection').classList.remove('hidden');
                    this.textContent = 'Simpan';
                    
                    // Scroll to recipient section
                    document.getElementById('recipientSection').scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }
            });

            // Initial calculation
            calculateExchange();
            updateTransferInfo();
            
            // Show recipient section by default for demo
            document.getElementById('recipientSection').classList.remove('hidden');
            document.getElementById('countryHint').classList.remove('hidden');
        });
    </script>
</x-app-layout>