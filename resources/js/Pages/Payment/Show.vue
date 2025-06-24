<template>
  <div>
    <div class="bg-blue-800 min-h-24 w-full p-5">
      <p class="text-white">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas posuere tellus sed dui porttitor pretium. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque sit amet nulla euismod, aliquet metus a, consequat ipsum. Vivamus volutpat consectetur tortor eget egestas. Integer nec dolor et ligula commodo tempor. Quisque fringilla eros augue, ut laoreet tellus pellentesque ut. Phasellus suscipit, tortor a pretium malesuada, augue elit elementum nunc, ut convallis nisi odio ut urna.</p>
    </div>

    <div
      class="relative flex flex-col items-center justify-center w-full min-h-screen p-6 overflow-hidden z-1 print:p-0 print:text-sm"
    >
      <div>
        <div class="mx-auto w-full md:max-w-6xl print:max-w-max">
          <ComponentCard>
            <div class="mb-8">
              <img src="images/logo/kalliope_logo.png" class="md:max-w-80 print:max-w-32"/>

              <div class="grid grid-cols-1 gap-6 pb-6 mt-6">
                <div class="grid grid-cols-2 gap-4">
                  <p>Case Number: {{reportItem?.item_id ?? ''}}</p>
                  <p>[Name or Alias]</p>
                </div>
                
                <p>By email/ social media contact: [to be completed]</p>

                <p class="text-end">Paris, <span v-if="reportReminderEmail">{{ dayjs(reportReminderEmail.created_at).format('DD/MM/YYYY') }}</span><span v-else>{{ dayjs().format('DD/MM/YYYY') }}</span></p>

                <p class="font-bold">UNDER ARMOUR’s trademark Infringement on internet
                Official cease and desist letter including a settlement agreement option</p>
              </div>

              <hr class="border-black">

              <div class="grid grid-cols-1 gap-6 pt-6">
                <p>Dear Madam or Sir,</p>

                <p>
                  We are contacting you as the legal counsel of Under Armour (hereinafter referred to as <span class="font-bold">“Under Armour”</span> or our <span class="font-bold">“Client”</span>), which manufactures and distributes innovative clothing and articles under the hereabove Trademarks. Under Armour is well-known worldwide in the sportwear field. 
                </p>

                <p>Our Client’s famous logo design and brand “UNDER ARMOUR” are protected in the world via numerous registrations, including the following trademarks (hereinafter the “Trademarks”):</p>
                <ul class="list-disc list-inside">
                  <li>European Union trademarks registered in 2002 No.002853927 and No. 002852721</li>
                  <li>International trademarks registered in 2009 No. 1007431 and No. 996450 designating China</li>
                  <li>International trademark registered in 2009 No. 3712052 designating the USA.</li>
                </ul>

                <p>However, Under Armour discovered that you are offering and/or were offering for sale products reproducing its Trademarks (hereinafter, the “Litigious Products”). Indeed, a notice-and-take-down has already been sent to the web platform where you were operating activities infringing Under Armour’s intellectual property rights and, as a response, the litigious content was deleted.</p>

                <p>Yet, our Client has never authorized you to use its Trademarks.</p>

                <p class="font-bold">We remind you that trademark infringement can be civil and criminal offences.</p>

                <p>At this stage, our Client would be ready to accept an amicable solution to this matter and, consequently, not to consider initiating any legal actions against you regarding your past activities in connection with the Litigious Products, if you agree with the following undertakings.</p>

                <p>Through this Settlement Agreement, you agree to comply with all the following within <span class="underline font-bold">8 days</span> from the date of this letter:</p> 

                <ol class="list-decimal list-inside">
                  <li>Cease all use, exploitation, commercialization, promotion and exhibition of the Litigious Products in any way;</li>
                  <li>Undertake to send us any reliable information you have regarding the origin of the Litigious Products (such as copy of orders, invoices, etc) via the downloading platform [Link to dowload portal];</li>
                  <li>Destroy all remaining stocks of Litigious Products you would still have;</li>
                  <li>Undertake to never infringe again, in the future, in any way, Under Armour’s intellectual property rights.</li>
                  <li>Pay financial compensation to Under Armour of {{ reportReminderEmail?.template?.price ?? 0 }} EUROS via the payment platform [Link to payment portal].</li>
                </ol>

                <p class="font-bold">By proceeding with the payment of the financial compensation, it shall be deemed also as signature and acceptance of all terms and conditions of this Settlement Agreement.</p>

                <p>However, should you fail to positively answer within the time limit, please be advised that our Client is seriously considering initiating any legal action against you in connection with the infringement of its Trademarks.</p>

                <p>You are thus to regard this letter as a <span class="font-bold underline">formal notice</span> pursuant to which our Client shall benefit from any applicable statute of limitations and generally any consequences granted by law.</p>

                <p>Sincerely,</p>
              </div>
              
              <div class="flex justify-end mt-6">
                <div class="text-center">

                  <img src="images/signature.gif" width="151" height="28" />

                  <p>Jérôme BUSCAIL</p>

                  <p class="text-sm italic">
                    Attorney at Law<br>
                    <a href="mailto:jbuscail@kalliope-law.com" class="text-blue-500 underline hover:text-blue-800">jbuscail@kalliope-law.com</a>
                  </p>
                </div>
              </div>
              
              <div v-show="!isLoading" class="md:max-w-3xl mx-auto">
                <form
                  id="payment-form"
                >
                  <div id="link-authentication-element" />
                  <div id="payment-element" />
                  <div class="mt-2">
                    <Button
                      id="submit"
                      :disabled="isLoading"
                      @click="handleSubmit"
                    >
                      Pay now
                    </Button>
                  </div>
                </form>
              </div>
            </div>

            <div class="flex justify-center border-t border-gray-200 pt-6">
              <img src="images/footer.png" class="md:max-w-3xl print:max-w-80" />
            </div>           
          </ComponentCard>
        </div>     
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { loadStripe } from "@stripe/stripe-js";
import dayjs from 'dayjs'

import ComponentCard from '@/components/common/ComponentCard.vue'
import Button from '@/components/ui/Button.vue';

const reportItem = computed(() => usePage().props.reportItem)
const reportReminderEmail = computed(() => usePage().props.reportReminderEmail)
const settings = computed(() => usePage().props.settings)

const isLoading = ref(false)
const stripe = ref(null)
const elements = ref(null)
const messages = ref([])

onMounted(() => {
  initStripe()
})

const initStripe = async () => {
  if (!settings.value.stripe_key) return

  stripe.value = await loadStripe(settings.value.stripe_key, { locale: 'en' });

  let paymentIntentId = localStorage.getItem('paymentIntentId') ?? null;

  const response = await axios.post(route('api.payment.create'), {
    price: reportReminderEmail.value.template.price,
    paymentIntentId
  });

  localStorage.setItem('paymentIntentId', response.data.paymentIntent);

  elements.value = stripe.value.elements({clientSecret: response.data.clientSecret});
  const paymentElement = elements.value.create('payment');
  paymentElement.mount("#payment-element");


  const linkAuthenticationElement = elements.value.create("linkAuthentication");
  linkAuthenticationElement.mount("#link-authentication-element");
  isLoading.value = false;  
}

const handleSubmit = async () => {
  if (isLoading.value) {
    return;
  }

  isLoading.value = true;

  const { error } = await stripe.value.confirmPayment({
    elements: elements.value,
    confirmParams: {
      return_url: `${window.location.origin}/return`
    }
  });

  if (error.type === "card_error" || error.type === "validation_error") {
    messages.value.push(error.message);
  } else {
    messages.value.push("An unexpected error occured.");
  }

  isLoading.value = false;
}
</script>