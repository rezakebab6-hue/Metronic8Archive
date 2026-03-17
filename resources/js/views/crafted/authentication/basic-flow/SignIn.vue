<template>
  <!--begin::Wrapper-->
  <div class="w-lg-500px p-10">
    <!--begin::Form-->
    <VForm
      class="form w-100"
      id="kt_login_signin_form"
      @submit="onSubmitLogin"
      :validation-schema="login"
    >
      <!--begin::Heading-->
      <div class="text-center mb-10">
        <!--begin::Title-->
        <h1 class="text-gray-900 mb-3">Sign In</h1>
        <!--end::Title-->

        <!--begin::Link-->
        <div class="text-gray-500 fw-semibold fs-4">
          New Here?
          <router-link to="/sign-up" class="link-primary fw-bold">
            Create an Account
          </router-link>
        </div>
        <!--end::Link-->
      </div>
      <!--end::Heading-->

      <!--begin::Input group-->
      <div class="fv-row mb-10">
        <label class="form-label fs-6 fw-bold text-gray-900">Email</label>
        <Field
          tabindex="1"
          class="form-control form-control-lg form-control-solid"
          type="text"
          name="email"
          autocomplete="off"
        />
        <div class="fv-plugins-message-container">
          <div class="fv-help-block">
            <ErrorMessage name="email" />
          </div>
        </div>
      </div>
      <!--end::Input group-->

      <!--begin::Input group-->
      <div class="fv-row mb-10">
        <div class="d-flex flex-stack mb-2">
          <label class="form-label fw-bold text-gray-900 fs-6 mb-0">Password</label>
          <router-link to="/password-reset" class="link-primary fs-6 fw-bold">
            Forgot Password ?
          </router-link>
        </div>
        <Field
          tabindex="2"
          class="form-control form-control-lg form-control-solid"
          type="password"
          name="password"
          autocomplete="off"
        />
        <div class="fv-plugins-message-container">
          <div class="fv-help-block">
            <ErrorMessage name="password" />
          </div>
        </div>
      </div>
      <!--end::Input group-->

      <!--begin::Actions-->
      <div class="text-center">
        <button
          tabindex="3"
          type="submit"
          ref="submitButton"
          id="kt_sign_in_submit"
          class="btn btn-lg btn-primary w-100 mb-5"
        >
          <span class="indicator-label">Continue</span>
          <span class="indicator-progress">
            Please wait...
            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
          </span>
        </button>

        <div class="text-center text-muted text-uppercase fw-bold mb-5">or</div>

        <a href="#" class="btn btn-flex flex-center btn-light btn-lg w-100 mb-5">
          <img
            alt="Logo"
            :src="getAssetPath('media/svg/brand-logos/google-icon.svg')"
            class="h-20px me-3"
          />
          Continue with Google
        </a>

        <a href="#" class="btn btn-flex flex-center btn-light btn-lg w-100 mb-5">
          <img
            alt="Logo"
            :src="getAssetPath('media/svg/brand-logos/facebook-4.svg')"
            class="h-20px me-3"
          />
          Continue with Facebook
        </a>

        <a href="#" class="btn btn-flex flex-center btn-light btn-lg w-100">
          <img
            alt="Logo"
            :src="getAssetPath('media/svg/brand-logos/apple-black.svg')"
            class="h-20px me-3"
          />
          Continue with Apple
        </a>
      </div>
      <!--end::Actions-->
    </VForm>
    <!--end::Form-->
  </div>
  <!--end::Wrapper-->
</template>

<script lang="ts">
import { getAssetPath } from "@/core/helpers/assets";
import { defineComponent, ref } from "vue";
import { ErrorMessage, Field, Form as VForm } from "vee-validate";
import { useAuthStore, type User } from "@/stores/auth";
import { useRouter } from "vue-router";
import Swal from "sweetalert2/dist/sweetalert2.js";
import * as Yup from "yup";

export default defineComponent({
  name: "sign-in",
  components: { Field, VForm, ErrorMessage },
  setup() {
    const store = useAuthStore();
    const router = useRouter();
    const submitButton = ref<HTMLButtonElement | null>(null);

    const login = Yup.object().shape({
      email: Yup.string().email().required().label("Email"),
      password: Yup.string().min(4).required().label("Password"),
    });

    const onSubmitLogin = async (values: any) => {
      values = values as User;
      store.logout();

      if (submitButton.value) {
        submitButton.value.disabled = true;
        submitButton.value.setAttribute("data-kt-indicator", "on");
      }

      await store.login(values);
      const error = Object.values(store.errors);

      if (error.length === 0) {
        Swal.fire({
          text: "Login berhasil!",
          icon: "success",
          buttonsStyling: false,
          confirmButtonText: "Ok!",
          heightAuto: false,
          customClass: { confirmButton: "btn fw-semibold btn-light-primary" },
        }).then(() => {
          if (store.isAdmin()) {
            router.push({ name: "dashboard" });
          } else {
            router.push({ name: "user-dashboard" });
          }
        });
      } else {
        Swal.fire({
          text: error[0] as string,
          icon: "error",
          buttonsStyling: false,
          confirmButtonText: "Coba lagi!",
          heightAuto: false,
          customClass: { confirmButton: "btn fw-semibold btn-light-danger" },
        }).then(() => {
          store.errors = {};
        });
      }

      submitButton.value?.removeAttribute("data-kt-indicator");
      if (submitButton.value) submitButton.value.disabled = false;
    };

    return { onSubmitLogin, login, submitButton, getAssetPath };
  },
});
</script>

<style>
/*
 * ============================================================
 *  ELEGANT SIGNIN OVERRIDE
 *  Hanya override styling Metronic — HTML tidak diubah sama sekali
 * ============================================================
 */

@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,500&display=swap');

:root {
  --elegant-primary:       #4f7ef8;
  --elegant-primary-dark:  #3563e9;
  --elegant-primary-glow:  rgba(79, 126, 248, 0.18);
  --elegant-surface2:      #1a1e28;
  --elegant-surface3:      #1e2230;
  --elegant-border:        rgba(255, 255, 255, 0.07);
  --elegant-border-focus:  rgba(99, 130, 246, 0.55);
  --elegant-text:          #eef0f6;
  --elegant-text-sub:      #8b93a7;
  --elegant-text-muted:    #4a5265;
}

/* Heading */
#kt_login_signin_form h1.text-gray-900 {
  font-family: 'Playfair Display', serif !important;
  font-size: 30px !important;
  font-weight: 600 !important;
  letter-spacing: -0.3px !important;
  color: var(--elegant-text) !important;
}

/* Subtitle */
#kt_login_signin_form .text-gray-500 {
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 14px !important;
  color: var(--elegant-text-sub) !important;
}

#kt_login_signin_form .link-primary {
  color: var(--elegant-primary) !important;
  font-weight: 600 !important;
}

/* Labels */
#kt_login_signin_form .form-label {
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  color: var(--elegant-text-sub) !important;
  letter-spacing: 0.02em !important;
  margin-bottom: 8px !important;
}

/* Input fields */
#kt_login_signin_form .form-control.form-control-solid {
  background-color: var(--elegant-surface2) !important;
  border: 1px solid var(--elegant-border) !important;
  border-radius: 10px !important;
  color: var(--elegant-text) !important;
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 14.5px !important;
  padding: 13px 16px !important;
  transition: all 0.25s ease !important;
  box-shadow: none !important;
}

#kt_login_signin_form .form-control.form-control-solid:focus {
  border-color: var(--elegant-border-focus) !important;
  background-color: var(--elegant-surface3) !important;
  box-shadow: 0 0 0 3px var(--elegant-primary-glow) !important;
}

#kt_login_signin_form .form-control.form-control-solid::placeholder {
  color: var(--elegant-text-muted) !important;
}

/* Forgot password */
#kt_login_signin_form .link-primary.fs-6 {
  color: var(--elegant-primary) !important;
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 12.5px !important;
  font-weight: 500 !important;
}

/* Submit button */
#kt_sign_in_submit.btn.btn-primary {
  background: var(--elegant-primary) !important;
  border-color: var(--elegant-primary) !important;
  border-radius: 10px !important;
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 15px !important;
  font-weight: 600 !important;
  padding: 14px !important;
  letter-spacing: 0.01em !important;
  transition: all 0.25s ease !important;
  box-shadow: none !important;
}

#kt_sign_in_submit.btn.btn-primary:hover:not(:disabled) {
  background: var(--elegant-primary-dark) !important;
  border-color: var(--elegant-primary-dark) !important;
  transform: translateY(-1px) !important;
  box-shadow: 0 8px 24px rgba(79, 126, 248, 0.35) !important;
}

#kt_sign_in_submit.btn.btn-primary:disabled {
  opacity: 0.7 !important;
}

/* OR divider */
#kt_login_signin_form .text-muted.text-uppercase {
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 11px !important;
  letter-spacing: 0.12em !important;
  color: var(--elegant-text-muted) !important;
}

/* Social buttons */
#kt_login_signin_form .btn.btn-light {
  background-color: var(--elegant-surface2) !important;
  border: 1px solid var(--elegant-border) !important;
  border-radius: 10px !important;
  color: var(--elegant-text-sub) !important;
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 14px !important;
  font-weight: 500 !important;
  padding: 12px 20px !important;
  transition: all 0.2s ease !important;
}

#kt_login_signin_form .btn.btn-light:hover {
  background-color: var(--elegant-surface3) !important;
  border-color: rgba(255, 255, 255, 0.14) !important;
  color: var(--elegant-text) !important;
  transform: translateY(-1px) !important;
}

/* Error messages */
#kt_login_signin_form .fv-help-block {
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  font-size: 12px !important;
  color: #f87171 !important;
  margin-top: 5px !important;
}
</style>