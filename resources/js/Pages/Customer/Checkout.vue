<template>
  <CustomerLayout>
<main class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 xl:gap-x-16">
            <div class="lg:col-span-7">
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 mb-8">Checkout</h1>
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                                <input type="email" id="email" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="your@email.com">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input type="tel" id="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="+44 123 456 7890">
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Shipping Address</h2>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="first-name" class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                                    <input type="text" id="first-name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                </div>
                                <div>
                                    <label for="last-name" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                                    <input type="text" id="last-name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                </div>
                            </div>
                            
                            <div>
                                <label for="company" class="block text-sm font-medium text-gray-700 mb-1">Company (Optional)</label>
                                <input type="text" id="company" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            </div>
                            
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                                <input type="text" id="address" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Street address">
                            </div>
                            
                            <div>
                                <input type="text" id="address-2" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Apartment, suite, etc. (optional)">
                            </div>
                            
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                                    <input type="text" id="city" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                </div>
                                <div>
                                    <label for="county" class="block text-sm font-medium text-gray-700 mb-1">County</label>
                                    <input type="text" id="county" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                </div>
                                <div>
                                    <label for="postal" class="block text-sm font-medium text-gray-700 mb-1">Postal Code *</label>
                                    <input type="text" id="postal" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Billing Address Same as Shipping -->
                        <div class="mt-4">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500" checked>
                                <span class="ml-2 text-sm text-gray-700">Billing address is the same as shipping address</span>
                            </label>
                        </div>
                    </div>

                    <!-- Shipping Options -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Delivery Options</h2>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="shipping" value="standard" class="text-orange-600 focus:ring-orange-500" checked>
                                <div class="ml-3 flex-1">
                                    <div class="flex justify-between">
                                        <span class="font-medium text-gray-900">Standard Delivery</span>
                                        <span class="text-gray-700">£5.99</span>
                                    </div>
                                    <p class="text-sm text-gray-500">3-5 business days</p>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="shipping" value="express" class="text-orange-600 focus:ring-orange-500">
                                <div class="ml-3 flex-1">
                                    <div class="flex justify-between">
                                        <span class="font-medium text-gray-900">Express Delivery</span>
                                        <span class="text-gray-700">£12.99</span>
                                    </div>
                                    <p class="text-sm text-gray-500">1-2 business days</p>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="shipping" value="next-day" class="text-orange-600 focus:ring-orange-500">
                                <div class="ml-3 flex-1">
                                    <div class="flex justify-between">
                                        <span class="font-medium text-gray-900">Next Day Delivery</span>
                                        <span class="text-gray-700">£19.99</span>
                                    </div>
                                    <p class="text-sm text-gray-500">Order before 2PM for next day delivery</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Payment Method</h2>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment" value="card" class="text-orange-600 focus:ring-orange-500" checked>
                                <div class="ml-3">
                                    <span class="font-medium text-gray-900">Credit / Debit Card</span>
                                    <div class="flex space-x-2 mt-1">
                                        <div class="w-8 h-5 bg-blue-600 rounded text-white text-xs flex items-center justify-center font-bold">VISA</div>
                                        <div class="w-8 h-5 bg-red-600 rounded text-white text-xs flex items-center justify-center font-bold">MC</div>
                                        <div class="w-8 h-5 bg-blue-800 rounded text-white text-xs flex items-center justify-center font-bold">AMEX</div>
                                    </div>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment" value="paypal" class="text-orange-600 focus:ring-orange-500">
                                <div class="ml-3">
                                    <span class="font-medium text-gray-900">PayPal</span>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment" value="bank" class="text-orange-600 focus:ring-orange-500">
                                <div class="ml-3">
                                    <span class="font-medium text-gray-900">Bank Transfer</span>
                                </div>
                            </label>
                        </div>
                        
                        <!-- Card Details Form -->
                        <div id="card-details" class="mt-4 p-4 bg-gray-50 rounded-lg">
                            <div class="space-y-4">
                                <div>
                                    <label for="card-number" class="block text-sm font-medium text-gray-700 mb-1">Card Number *</label>
                                    <input type="text" id="card-number" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="1234 5678 9012 3456">
                                </div>
                                
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="expiry" class="block text-sm font-medium text-gray-700 mb-1">Expiry Date *</label>
                                        <input type="text" id="expiry" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="MM/YY">
                                    </div>
                                    <div>
                                        <label for="cvv" class="block text-sm font-medium text-gray-700 mb-1">CVV *</label>
                                        <input type="text" id="cvv" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="123">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="cardholder" class="block text-sm font-medium text-gray-700 mb-1">Cardholder Name *</label>
                                    <input type="text" id="cardholder" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Name on card">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-6">Order Summary</h2>
                    
                    <!-- Cart Items -->
                     <!-- {{ cartItemArray.items }} -->
                    <div class="space-y-4 mb-6">
                        <div class="flex items-center space-x-4" v-for="(item, index) in cartItemArray.items" :key="index">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                <div class="w-12 h-12 bg-gray-300 rounded"></div>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-900">{{ item.food.name }}</h3>
                                <p class="text-sm text-gray-500">Brand: {{ item.food.branch.name }}</p>
                                <p class="text-sm text-gray-500">Qty: {{ item.quentity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900">£ {{ item.food.base_price }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <!-- <div class="mb-6">
                        <div class="flex space-x-2">
                            <input type="text" placeholder="Discount code" class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition-colors">Apply</button>
                        </div>
                    </div> -->

                    <!-- Order Totals -->
                    <div class="border-t pt-4 space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>£ {{ cartItemArray.total }}.00</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span>£5.00</span>
                        </div>
                        <!-- <div class="flex justify-between text-gray-600">
                            <span>VAT (20%)</span>
                            <span>£12,191.40</span>
                        </div> -->
                        <div class="flex justify-between text-lg font-semibold text-gray-900 border-t pt-3">
                            <span>Total</span>
                            <span>£ {{ cartItemArray.total + 5.00 }}</span>
                        </div>
                    </div>

                    <!-- Place Order Button -->
                    <button class="w-full mt-6 bg-orange-600 text-white py-3 px-4 rounded-md hover:bg-orange-700 transition-colors font-medium">
                        Place Order
                    </button>
                    
                    <!-- Security Notice -->
                    <div class="mt-4 flex items-center justify-center text-sm text-gray-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-9a2 2 0 00-2-2H6a2 2 0 00-2 2v9a2 2 0 002 2zm10-12V9a4 4 0 00-8 0v2m8 0V9a4 4 0 00-4-4 4 4 0 00-4 4v2"></path></svg>
                        <span>Secure SSL encrypted checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
  </CustomerLayout>
</template>


<script setup>
import { ref, computed, onMounted } from "vue";
import { Link, router } from "@inertiajs/vue3";
import {
  Dialog,
  DialogPanel,
  DialogTitle,
  TransitionRoot,
} from "@headlessui/vue";
import { CreditCardIcon, MapPinIcon } from "@heroicons/vue/24/outline";
import CustomerLayout from "@/Layouts/CustomerLayout.vue";

const props = defineProps({
  auth: Object,
  cartItemArray: {
    type: Array,
    default: () => [],
  },
  previous_url: {
    type: String,
    default: "",
  },
  branch: {
    type: Object,
    required: true,
    validator: (value) => {
      return value && typeof value.id !== "undefined";
    },
  },
});

// State management
const isPayOpen = ref(false);
const paymentMethod = ref(null);
const paymentRef = ref("");
const cart = ref([]);
const orderType = ref(
  JSON.parse(localStorage.getItem("selectedItem")).order_type
);
const selectedAddress = ref(null);
const selectedPaymentMethod = ref("mobile");
const deliveryNotes = ref("");
const isAddressModalOpen = ref(false);
const isProcessing = ref(false);
const errors = ref({});
const validationErrors = ref({});

// Form state for new address
const newAddress = ref({
  address_label: "",
  address: "",
  latitude: null,
  longitude: null,
  is_default: false,
});

// Load cart data on component mount
onMounted(() => {
  loadCart();
  if (orderType.value === "delivery") {
    initializeAddress();
  }
});

// Initialize default address if available
const initializeAddress = () => {
  if (props.addresses?.length > 0) {
    const defaultAddress =
      props.addresses.find((addr) => addr.is_default) || props.addresses[0];
    selectedAddress.value = defaultAddress;
  }
};

// Load cart data from session storage
const loadCart = () => {
  console.log(orderType.value, "focus");

  try {
    const savedCart = localStorage.getItem("selectedItem");

    if (!savedCart) {
      redirectToMenu();
      return;
    }

    const cartData = JSON.parse(savedCart);
    console.log("Cart Data:", cartData);

    // Validate cart data structure
    // if (!cartData || !cartData.items || !Array.isArray(cartData.items)) {
    //   console.log("Invalid cart data structure");
    //   sessionStorage.removeItem("foodCart");
    //   redirectToMenu();
    //   return;
    // }

    // // Check if cart belongs to current branch
    // if (!props.branch?.id) {
    //   console.log("Branch data is missing");
    //   redirectToMenu();
    //   return;
    // }

    // if (Number(cartData.items[0].branch_id) !== Number(props.branch.id)) {
    //   console.log("Cart belongs to a different branch");
    //   redirectToMenu();
    //   return;
    // }

    cart.value = cartData.items;
    console.log("Cart items loaded:", cart.value);

    console.log("cart itmes", cart.value);
    orderType.value = cartData.order_type;
    console.log("Order Type set to:", orderType.value);
  } catch (error) {
    console.error("Error loading cart:", error);
    showError("Error loading cart data");
    sessionStorage.removeItem("foodCart");
    redirectToMenu();
  }
};

// Helper function to redirect to menu
const redirectToMenu = () => {
  if (props.branch?.id) {
    router.visit(
      route("customer.branch.menu", {
        branch: props.branch.id,
      })
    );
  } else {
    router.visit("/");
  }
};

// Error handling helper
const showError = (message) => {
  errors.value = { message };
  setTimeout(() => {
    errors.value = {};
  }, 5000);
};

// Computed properties
const subtotal = computed(() => {
  if (!cart.value?.length) return 0;
  return cart.value.reduce((total, item) => total + Number(item.total), 0);
});

const deliveryFee = computed(() => {
  return orderType.value === "delivery" ? 2.99 : 0;
});

const total = computed(() => {
  const baseTotal = subtotal.value;
  return orderType.value === "delivery"
    ? baseTotal + deliveryFee.value
    : baseTotal;
});

// Validation functions
const validateAddress = () => {
  if (orderType.value === "delivery" && !selectedAddress.value) {
    validationErrors.value.address = "Please select a delivery address";
    return false;
  }
  return true;
};

const validatePaymentMethod = () => {
  if (!selectedPaymentMethod.value) {
    validationErrors.value.payment = "Please select a payment method";
    return false;
  }
  return true;
};

const validateCart = () => {
  if (!cart.value?.length) {
    validationErrors.value.cart = "Your cart is empty";
    return false;
  }
  return true;
};

const validateMinimumOrder = () => {
  const minimumOrder = props.branch.minimum_order || 0;
  if (subtotal.value < minimumOrder) {
    validationErrors.value.minimum = `Minimum order amount is £${minimumOrder}`;
    return false;
  }
  return true;
};

const completeOrder = () => {
  const orderData = {
    order_type: orderType.value,
    branch_id: props.branch.id,
    items: cart.value.map((item) => ({
      food_id: item.id,
      quantity: item.qty,
      special_instructions: item.instructions || "",
      order_extras: item.selected_extras || [],
      unit_price: item.base_price,
      subtotal: item.total,
    })),
    payment_method:
      selectedPaymentMethod.value === "mobile"
        ? paymentMethod.value
        : selectedPaymentMethod.value,
    paymentRef: paymentRef.value,
    subtotal: subtotal.value,
    total_amount: total.value,
  };
  validationErrors.value = {};

  // Run all validations
  const isValid =
    validateCart() &&
    validateAddress() &&
    validatePaymentMethod() &&
    validateMinimumOrder();

  if (!isValid) {
    return;
  }

  isProcessing.value = true;

  // Only add delivery-related fields if it's a delivery order
  if (orderType.value === "delivery") {
    orderData.delivery_address = selectedAddress.value?.address;
    orderData.delivery_latitude = selectedAddress.value?.latitude;
    orderData.delivery_longitude = selectedAddress.value?.longitude;
    orderData.delivery_notes = deliveryNotes.value;
    orderData.delivery_fee = deliveryFee.value;
  }

  console.log("Submitting order:", orderData);

  router.post(route("customer.orders.store"), orderData, {
    onSuccess: (page) => {
      localStorage.removeItem("selectedItem");
      const urlParts = page.url.split("/");
      console.log(urlParts);
      const orderId = urlParts[urlParts.length - 1];

      if (orderId) {
        router.visit(route("customer.orders.show", { order: orderId }));
      } else {
        showError("Failed to process order. Please try again.");
        isProcessing.value = false;
      }
    },
    onError: (e) => {
      console.error("Error:", e);
      isProcessing.value = false;
      validationErrors.value = e;
    },
  });
};

// Place order
const placeOrder = () => {
  if (selectedPaymentMethod.value != "mobile") {
    completeOrder();
  } else {
    isPayOpen.value = true;
  }
};

// Address management
const openAddressModal = () => {
  isAddressModalOpen.value = true;
};

const closeAddressModal = () => {
  isAddressModalOpen.value = false;
  newAddress.value = {
    address_label: "",
    address: "",
    latitude: null,
    longitude: null,
    is_default: false,
  };
  validationErrors.value = {};
};

const saveAddress = () => {
  router.post(route("customer.addresses.store"), newAddress.value, {
    onSuccess: () => {
      closeAddressModal();
      router.reload({ only: ["addresses"] });
    },
    onError: (errors) => {
      validationErrors.value = errors;
    },
  });
};

const setDefaultAddress = (address) => {
  router.post(
    route("customer.addresses.setDefault", { address: address.id }),
    {},
    {
      onSuccess: () => {
        router.reload({ only: ["addresses"] });
      },
    }
  );
};

const deleteAddress = (address) => {
  if (confirm("Are you sure you want to delete this address?")) {
    router.delete(route("customer.addresses.delete", { address: address.id }), {
      onSuccess: () => {
        router.reload({ only: ["addresses"] });
      },
    });
  }
};

// Format currency helper
const formatCurrency = (value) => {
  return new Intl.NumberFormat("en-BD", {
    style: "currency",
    currency: "BDT",
    minimumFractionDigits: 2,
  }).format(Number(value));
};
</script>
