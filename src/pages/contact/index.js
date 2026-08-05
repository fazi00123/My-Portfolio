import React, { useState, useEffect } from "react";
import "./style.css";
import { Helmet, HelmetProvider } from "react-helmet-async";
import { meta } from "../../content_option";
import { Container, Row, Col } from "react-bootstrap";
import { contactConfig } from "../../content_option";

export const ContactUs = () => {
  const [formData, setFormdata] = useState({
    email: "",
    name: "",
    message: "",
    loading: false,
  });

  const [popup, setPopup] = useState({
    show: false,
    type: "",       // "success" or "error"
    message: "",
  });

  // Auto-close popup after 4 seconds
  useEffect(() => {
    if (popup.show) {
      const timer = setTimeout(() => setPopup((p) => ({ ...p, show: false })), 4000);
      return () => clearTimeout(timer);
    }
  }, [popup.show]);

  const handleSubmit = (e) => {
    e.preventDefault();
    setFormdata((prev) => ({ ...prev, loading: true }));

    const payload = {
      name: formData.name,
      email: formData.email,
      message: formData.message,
    };

    fetch(contactConfig.MAIL_API_URL || "./send_mail.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.status === "success") {
          setFormdata({ email: "", name: "", message: "", loading: false });
          setPopup({ show: true, type: "success", message: data.message || "Your message has been sent!" });
        } else {
          setFormdata((prev) => ({ ...prev, loading: false }));
          setPopup({ show: true, type: "error", message: data.message || "Failed to send. Please try again." });
        }
      })
      .catch(() => {
        setFormdata((prev) => ({ ...prev, loading: false }));
        setPopup({ show: true, type: "error", message: "Connection error. Please check your server." });
      });
  };

  const handleChange = (e) => {
    setFormdata({
      ...formData,
      [e.target.name]: e.target.value,
    });
  };

  return (
    <HelmetProvider>
      <Container id="contact" className="lg:pb-4 pb-1">
        <Helmet>
          <meta charSet="utf-8" />
          <title>{meta.title} | Contact</title>
          <meta name="description" content={meta.description} />
        </Helmet>
        <Row className="mb-5 mt-3 pt-md-3">
          <Col lg="8">
            <h1 className="display-4 mb-4">Contact Me</h1>
            <hr className="t_border my-4 ml-0 text-left" />
          </Col>
        </Row>
        <Row className="sec_sp">
        {/* ── Custom Popup Notification ── */}
        {popup.show && (
          <div className="contact__popup__overlay" onClick={() => setPopup((p) => ({ ...p, show: false }))}>
            <div
              className={`contact__popup ${popup.type === "success" ? "popup--success" : "popup--error"}`}
              onClick={(e) => e.stopPropagation()}
            >
              <div className="popup__icon">
                {popup.type === "success" ? (
                  <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="26" cy="26" r="25" stroke="currentColor" strokeWidth="2"/>
                    <path d="M14 27l8 8 16-16" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"/>
                  </svg>
                ) : (
                  <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="26" cy="26" r="25" stroke="currentColor" strokeWidth="2"/>
                    <path d="M18 18l16 16M34 18L18 34" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round"/>
                  </svg>
                )}
              </div>
              <h4 className="popup__title">
                {popup.type === "success" ? "Message Sent!" : "Send Failed"}
              </h4>
              <p className="popup__message">{popup.message}</p>
              <button
                className="popup__close"
                onClick={() => setPopup((p) => ({ ...p, show: false }))}
              >
                Close
              </button>
            </div>
          </div>
        )}
          <Col lg="5" className="mb-5">
            <h3 className="color_sec py-4">Get in touch</h3>
            <address>
              <strong>Email:</strong>{" "}
              <a href={`mailto:${contactConfig.YOUR_EMAIL}`}>
                {contactConfig.YOUR_EMAIL}
              </a>
              <br />
              <br />
              {contactConfig.hasOwnProperty("YOUR_FONE") ? (
                <p>
                  <strong>Phone:</strong>{" "}
                  <a href={`tel:${contactConfig.YOUR_FONE}`}>
                    {contactConfig.YOUR_FONE}
                  </a>
                </p>
              ) : (
                ""
              )}
            </address>
            <p>{contactConfig.description}</p>
          </Col>
          <Col lg="7" className="d-flex align-items-center">
            <form onSubmit={handleSubmit} className="contact__form w-100">
              <Row>
                <Col lg="6" className="form-group">
                  <input
                    className="form-control"
                    id="name"
                    name="name"
                    placeholder="Name"
                    value={formData.name || ""}
                    type="text"
                    required
                    onChange={handleChange}
                  />
                </Col>
                <Col lg="6" className="form-group">
                  <input
                    className="form-control rounded-0"
                    id="email"
                    name="email"
                    placeholder="Email"
                    type="email"
                    value={formData.email || ""}
                    required
                    onChange={handleChange}
                  />
                </Col>
              </Row>
              <textarea
                className="form-control rounded-0"
                id="message"
                name="message"
                placeholder="Message"
                rows="5"
                value={formData.message}
                onChange={handleChange}
                required
              ></textarea>
              <br />
              <Row>
                <Col lg="12" className="form-group">
                  <button className="btn ac_btn" type="submit">
                    {formData.loading ? "Sending..." : "Send"}
                  </button>
                </Col>
              </Row>
            </form>
          </Col>
        </Row>
      </Container>
      <div className={formData.loading ? "loading-bar" : "d-none"}></div>
    </HelmetProvider>
  );
};
