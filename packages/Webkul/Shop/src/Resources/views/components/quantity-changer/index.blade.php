@props([
    'name'      => '',
    'value'     => 1,
    'minValue'  => 1,
    'removable' => false,
])

<v-quantity-changer
    {{ $attributes->merge(['class' => 'flex items-center border border-navyBlue']) }}
    name="{{ $name }}"
    value="{{ $value }}"
    min-value="{{ $minValue }}"
    is-removable="{{ $removable ? '1' : '0' }}"
>
</v-quantity-changer>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-quantity-changer-template"
    >
        <div>
            <span
                v-if="isAtMinValue"
                class="icon-bin cursor-pointer text-2xl"
                role="button"
                tabindex="0"
                aria-label="@lang('shop::app.components.quantity-changer.remove-item')"
                @click="remove"
            >
            </span>

            <span
                v-else
                class="icon-minus text-2xl"
                :class="atMinValue ? 'cursor-not-allowed opacity-40' : 'cursor-pointer'"
                role="button"
                tabindex="0"
                :aria-disabled="atMinValue"
                aria-label="@lang('shop::app.components.quantity-changer.decrease-quantity')"
                @click="decrease"
            >
            </span>

            <input
                type="text"
                inputmode="numeric"
                pattern="[0-9]*"
                class="w-10 select-none border-0 bg-transparent text-center outline-none max-sm:w-8 max-sm:text-sm"
                v-model="quantity"
                @input="sanitize"
                @blur="commit"
                @keydown.enter="commit"
            />

            <span
                class="icon-plus cursor-pointer text-2xl"
                role="button"
                tabindex="0"
                aria-label="@lang('shop::app.components.quantity-changer.increase-quantity')"
                @click="increase"
            >
            </span>

            <v-field
                type="hidden"
                :name="name"
                v-model="quantity"
            ></v-field>
        </div>
    </script>

    <script type="module">
        app.component("v-quantity-changer", {
            template: '#v-quantity-changer-template',

            props:['name', 'value', 'minValue', 'isRemovable'],

            data() {
                return  {
                    quantity: this.value,
                }
            },

            computed: {
                /**
                 * Whether the quantity is at (or below) the minimum and cannot be
                 * decreased further. Used to dim/disable the minus icon.
                 */
                atMinValue() {
                    return Number(this.quantity) <= Number(this.minValue);
                },

                /**
                 * Whether the trash icon should replace the minus icon. Only when
                 * removal is enabled and the quantity cannot be decreased further.
                 */
                isAtMinValue() {
                    return this.isRemovable == '1' && this.atMinValue;
                },
            },

            watch: {
                value() {
                    this.quantity = this.value;
                },
            },

            methods: {
                increase() {
                    this.$emit('change', ++this.quantity);
                },

                decrease() {
                    if (this.quantity > this.minValue) {
                        this.quantity -= 1;

                        this.$emit('change', this.quantity);
                    }
                },

                remove() {
                    this.$emit('remove');
                },

                /**
                 * Strip anything non-numeric as the user types, so typing
                 * stays possible without letting the value become invalid.
                 */
                sanitize() {
                    this.quantity = this.quantity.toString().replace(/[^0-9]/g, '');
                },

                /**
                 * Clamp and emit the typed value once the user is done
                 * (on blur or Enter), the same way increase()/decrease() do.
                 */
                commit() {
                    let value = parseInt(this.quantity, 10);

                    if (isNaN(value) || value < Number(this.minValue)) {
                        value = Number(this.minValue);
                    }

                    this.quantity = value;

                    this.$emit('change', this.quantity);
                },
            }
        });
    </script>
@endpushOnce
