import React from "react";
import { Home } from "../pages/home";
import { Portfolio } from "../pages/portfolio";
import { ContactUs } from "../pages/contact";
import { About } from "../pages/about";
import { Socialicons } from "../components/socialicons";
import { FaWhatsapp } from "react-icons/fa";
import { contactConfig } from "../content_option";

function AppRoutes() {
  return (
    <div className="s_c">
      <Home />
      <About />
      <Portfolio />
      <ContactUs />
      <Socialicons />
      <a
        href={`https://wa.me/${contactConfig.YOUR_FONE.replace(/[^0-9]/g, "")}`}
        className="whatsapp_float"
        target="_blank"
        rel="noopener noreferrer"
      >
        <FaWhatsapp />
      </a>
    </div>
  );
}

export default AppRoutes;
