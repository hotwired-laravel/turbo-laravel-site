import { Controller } from "@hotwired/stimulus";

const STORAGE_KEY = "turbo-laravel:language";
const LANGUAGES = ["php", "rust"];

// Switches the homepage samples between the PHP and Rust ports. Every tab on the page
// follows one choice, saved for the next visit. CSS shows the code for
// <html data-language>, which the inline script in the page sets before the first paint.
export default class extends Controller {
  static targets = ["tab"];

  connect() {
    this.#apply(this.constructor.stored());
  }

  select({ params: { language } }) {
    try {
      localStorage.setItem(STORAGE_KEY, language);
    } catch {}

    this.#apply(language);
  }

  static stored() {
    try {
      const language = localStorage.getItem(STORAGE_KEY);

      return LANGUAGES.includes(language) ? language : "php";
    } catch {
      return "php";
    }
  }

  #apply(language) {
    document.documentElement.dataset.language = language;

    this.tabTargets.forEach((tab) => {
      tab.setAttribute("aria-pressed", tab.dataset.languageLanguageParam === language);
    });
  }
}
