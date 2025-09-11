<template>
  <div class="min-h-screen bg-white dark:bg-gray-900">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <!-- Logo and Brand -->
          <div class="flex items-center">
            <div class="flex-shrink-0 flex items-center">
              <Link href="/">
              <span class="text-2xl font-bold text-orange-500 dark:text-orange-400">Rapidboilerparts</span>
              </Link>
            </div>
          </div>

          <!-- Desktop Navigation -->
          <div class="hidden md:flex items-center space-x-8">
            <!-- Navigation Links -->
            <div class="flex items-center space-x-6">
              <Link href="/locations"
                class="text-gray-700 dark:text-gray-300 hover:text-orange-500 dark:hover:text-orange-400">Our
              Brand
              </Link>
              <Link href="/customer/orders"
                class="text-gray-700 dark:text-gray-300 hover:text-orange-500 dark:hover:text-orange-400">Orders</Link>
            </div>

            <!-- Action Icons -->
            <div class="flex items-center space-x-4">
              <button @click="showCartSidebar = !showCartSidebar" class="relative p-2 text-gray-600 dark:text-gray-400 hover:text-orange-500 dark:hover:text-orange-400">
  <i class="fa-solid fa-cart-shopping text-xl"></i>

  <!-- Badge -->
  <span
        class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-orange-500 rounded-full">
    {{ cartItemData.length }}
  </span>
</button>
<transition name="slide">
  <div v-if="showCartSidebar" 
       class="fixed top-0 right-0 h-full 
              w-[90%] sm:w-[400px] md:w-[450px] lg:w-[500px] 
              bg-white dark:bg-gray-900 shadow-lg z-50 flex flex-col">
    
    <!-- Header -->
    <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-gray-800">
      <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">Shopping Cart</h2>
      <button @click="showCartSidebar = false" class="text-gray-500 hover:text-orange-500">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    
    <!-- Cart Items -->
    <div class="flex-1 overflow-y-auto p-4">
      <div v-if="cartItemData.length === 0" class="text-gray-500 dark:text-gray-400 text-center mt-8">
        Your cart is empty.
      </div>
      <div v-else>
        
        <!-- Header row -->
        <div class="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700 font-semibold text-gray-700 dark:text-gray-200">
          <div class="w-2/4 truncate">Item</div>
          <div class="w-1/4 text-right">Amount</div>
          <div class="w-1/4 text-right">Action</div>
        </div>

        <!-- Items list -->
        <div v-for="item in cartItemData" :key="item.id" class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-800">
          
          <!-- Item name & quantity -->
          <div class="w-2/4 truncate">
            <div class="font-semibold text-gray-700 dark:text-gray-200">{{ item.food.name }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Qty: {{ item.quentity }} x £{{ item.food.base_price }}
            </div>
          </div>

          <!-- Item total price -->
          <div class="w-1/4 text-right font-bold text-orange-500 dark:text-orange-400">
            £{{ item.food.base_price * item.quentity }}
          </div>

          <!-- Action: Delete icon -->
          <div class="w-1/4 text-right">
            <button @click="removeFromCart(item.id)" class="text-red-500 hover:text-red-700">
              <i class="fas fa-trash-alt"></i>
            </button>
          </div>
        </div>

        <!-- Cart total -->
        <div class="mt-4 text-right font-bold text-lg text-gray-800 dark:text-gray-200">
          Total: £{{ cartTotal }}
        </div>

      </div>
    </div>

    <!-- Checkout button -->
    <!-- Footer Buttons -->
<div class="p-4 border-t border-gray-200 dark:border-gray-800 flex space-x-2">
  <!-- Continue Shopping -->
  <button 
    @click="showCartSidebar = false"
    class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 py-2 rounded hover:bg-gray-300 dark:hover:bg-gray-600">
    Continue Shopping
  </button>

  <!-- Checkout -->
  <button 
    @click="router.visit(route('checkout'))" 
    class="flex-1 bg-orange-500 text-white py-2 rounded hover:bg-orange-600">
    Checkout
  </button>
</div>
  </div>
</transition>

              <div v-if="auth.user" class="relative">
                <button @click="showProfileMenu = !showProfileMenu" class="flex items-center space-x-2">
                  <div class="h-8 w-8 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ auth.user?.name?.charAt(0)
                    }}</span>
                  </div>
                </button>

                <div v-if="showProfileMenu"
                  class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5">
                  <div class="py-1">
                    <Link v-if="user.role !== 'customer'" :href="route('admin.dashboard')"
                      class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    Dashboard</Link>
                    <Link v-if="user.role !== 'customer'" :href="route('profile.edit')"
                      class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    Profile</Link>
                    <button @click="logout"
                      class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Sign
                      out</button>
                  </div>
                </div>
              </div>
              <div v-else class="flex items-center space-x-4">
                <button @click="showAuthModal = true"
                  class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">Sign In</button>
              </div>

              <!-- Add the Auth Modal -->
              <AuthModal v-model="showAuthModal" :redirect-url="currentPath" />
            </div>
          </div>

          <!-- Mobile menu button -->
          <div class="md:hidden flex items-center">
            <button @click="isMobileMenuOpen = !isMobileMenuOpen"
              class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-300 hover:text-orange-500 dark:hover:text-orange-400">
              <i :class="isMobileMenuOpen ? 'fas fa-times' : 'fas fa-bars'" class="text-xl"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile menu -->
      <div v-show="isMobileMenuOpen" class="md:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1">
          <a href="#"
            class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Menu</a>
          <a href="#"
            class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Restaurants</a>
          <a href="#"
            class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Orders</a>
          <a href="#"
            class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16 min-h-screen bg-gray-50 dark:bg-gray-900">
      <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <slot :add-to-cart="addToCartProp"></slot>
      </div>
    </main>


    <!-- Footer -->
    <footer class="border-t border-gray-200 dark:border-gray-800" id="footer">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <!-- About Section -->
          <div>
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Pages</h3>
            <div class="mt-4 space-y-4">
              <Link :href="route('about')"
                class="block text-base text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-300">
              About Us
              </Link>
            </div>
          </div>

          <!-- Support Section -->
          <div>
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Quick Links</h3>
            <div class="mt-4 space-y-4">
              <Link :href="route('privacy')"
                class="block text-base text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-300">
              Privacy Policy
              </Link>
              <Link :href="route('terms')"
                class="block text-base text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-300">
              Terms
              and Conditions</Link>
            </div>
          </div>

          <!-- Delivery Section -->
          <div>
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Follow Us</h3>
            <div class="mt-4 flex space-x-4">
              <a href="https://www.facebook.com/rentnroomsuk " target="_blank"
                class="text-base text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-300">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="https://www.youtube.com/@rentandrooms" target="_blank"
                class="text-base text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-300">
                <i class="fa-brands fa-youtube"></i>
              </a>
            </div>

          </div>

          <!-- Contact Section -->
          <div>
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Contact Us</h3>
            <div class="mt-4 space-y-4">
              <p class="text-base text-gray-500 dark:text-gray-400">Rapidboilerparts Inc.</p>
              <p class="text-base text-gray-500 dark:text-gray-400">123 Food Street</p>
              <p class="text-base text-gray-500 dark:text-gray-400">contact@rapidboilerparts.co.uk</p>
            </div>
          </div>
        </div>

        <!-- Footer Bottom -->
        <div class="mt-12 border-t border-gray-200 dark:border-gray-800 pt-8">
          <p class="text-base text-gray-400 text-center">&copy; {{ new Date().getFullYear() }} Rapidboilerparts. All
            rights
            reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { Link, usePage, router } from "@inertiajs/vue3";
import AuthModal from "@/Components/Auth/AuthModal.vue";
const isMobileMenuOpen = ref(false);
const showProfileMenu = ref(false);
const showAuthModal = ref(false);
const showCartSidebar = ref(false);
const { props } = usePage();
const user = props.auth.user;
import { toast } from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';

const auth = computed(() => usePage().props.auth);
const currentPath = computed(() => window.location.pathname);



// 

const propsData = defineProps({
  cartItems : {
    type: Array
  }
})

const cartItemData = ref(propsData.cartItems ?? []);

const cartTotal = computed(() => {
  return cartItemData.value.reduce(
    (sum, item) => sum + item.food.base_price * item.quentity,
    0
  );
});

// Example remove function
function removeFromCart(itemId) {
router.delete(route('cart-item-delete', itemId), {
  preserveState: true,
  onSuccess: (page) => {
    cartItemData.value = page.props.cartItems;
    toast.success(page.props.flash.success, { autoClose: 3000 });
  },
  onError: (error) => console.error(error),
});
}

const addToCartProp = (product) => {
  router.post(route('add-to-cart'), product, {
    preserveState: true,
    onSuccess: (page) =>{
          cartItemData.value = page.props.cartItems;
          toast.success(page.props.flash.success, {
          autoClose: 3000,
      });
    },
    onError: (error) => {
      console.log(error);
    }
  })
}

const logout = () => {
  router.post(route("logout"));
};
</script>

<style scoped>
/* Add any component-specific styles here */
#footer {
  background: #f9edea;
}

#footer h3,
a,
p {
  color: black;
}

.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}
.slide-enter-to, .slide-leave-from {
  transform: translateX(0%);
}
</style>
