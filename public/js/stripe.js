// This is your test publishable API key.
const stripe = Stripe("pk_test_51MjNeMDbJZ8I47tRRMlema91oeUfxjuzlAnqgQKJOBxJn3CkH4Mo58GJkVDEuMM4x6kcAYxlnQ7fmTXRTLus8nu800Zsx300BB");

let elements;

initialize();
checkStatus();

document
  .querySelector("#payment-form")
  .addEventListener("submit", handleSubmit);

// Fetches a payment intent and captures the client secret
async function initialize()
{
    try {
      // clientSecret set in the backend and ready for use without fetching
        const domElement = document.getElementById('client-secret');
        const clientSecret = domElement.dataset.clientSecret;

        elements = stripe.elements({ clientSecret });

        const paymentElementOptions = {
            layout: "tabs",
        };

        const paymentElement = elements.create("payment", paymentElementOptions);
        paymentElement.mount("#payment-element");
    } catch (error) {
        console.error('Error:', error);
    }
}

async function handleSubmit(e)
{
    e.preventDefault();
    setLoading(true);

    let client = elements._commonOptions.clientSecret.clientSecret;
    const { error } = await stripe.confirmPayment({
        elements,
        confirmParams: {
          // Make sure to change this to your payment completion page
            return_url: "http://training.local/techshop/index.php?page=stripe-checkout",
        },
    });

  // This point will only be reached if there is an immediate error when
  // confirming the payment. Otherwise, your customer will be redirected to
  // your `return_url`. For some payment methods like iDEAL, your customer will
  // be redirected to an intermediate site first to authorize the payment, then
  // redirected to the `return_url`.
    if (error.type === "card_error" || error.type === "validation_error") {
        showMessage(error.message);
    } else {
        showMessage("An unexpected error occurred.");
    }

    setLoading(false);
}

// Fetches the payment intent status after payment submission
async function checkStatus()
{
    const clientSecret = new URLSearchParams(window.location.search).get(
        "payment_intent_client_secret"
    );

    if (!clientSecret) {
        return;
    }

    const { paymentIntent } = await stripe.retrievePaymentIntent(clientSecret);
// console.log(paymentIntent); return;
    switch (paymentIntent.status) {
        case "succeeded":
            showMessage("Payment succeeded!", paymentIntent.status);
        break;
        case "processing":
            showMessage("Your payment is processing.");
        break;
        case "requires_payment_method":
            showMessage("Your payment was not successful, please try again.");
        break;
        default:
            showMessage("Something went wrong.");
        break;
    }
}

// ------- UI helpers -------

function showMessage(messageText, statusText)
{
    const messageContainer = document.querySelector("#payment-message");

    messageContainer.classList.remove("hidden");
    messageContainer.textContent = messageText;

    setTimeout(function () {
        messageContainer.classList.add("hidden");
        messageContainer.textContent = "";

      // Delay for redirection for message to appear and better UX
        if (statusText === "succeeded") {
            window.location.href = "index.php?page=payment-completed";
        }
    }, 6000);
}

// Show a spinner on payment submission
function setLoading(isLoading)
{
    if (isLoading) {
      // Disable the button and show a spinner
        document.querySelector("#submit").disabled = true;
        document.querySelector("#spinner").classList.remove("hidden");
        document.querySelector("#button-text").classList.add("hidden");
    } else {
        document.querySelector("#submit").disabled = false;
        document.querySelector("#spinner").classList.add("hidden");
        document.querySelector("#button-text").classList.remove("hidden");
    }
}
