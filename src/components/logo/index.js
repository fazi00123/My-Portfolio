import React from "react";
import "./style.css";

const Logo = () => {
  return (
    <div className="logo-container">
      <svg
        width="45"
        height="45"
        viewBox="0 0 100 100"
        className="logo-svg"
        xmlns="http://www.w3.org/2000/svg"
      >
        {/* Sleek outer hexagon outline */}
        <polygon
          points="50,5 90,28 90,72 50,95 10,72 10,28"
          className="logo-bg"
        />
        {/* Monogram MFI styled geometrically */}
        {/* Letter M on the left/middle */}
        <path
          d="M 22 65 V 35 L 36 50 L 50 35 V 65"
          className="logo-line"
          strokeLinecap="round"
          strokeLinejoin="round"
        />
        {/* Letter F sharing the middle stem and extending right */}
        <path
          d="M 50 35 H 74 M 50 50 H 68 V 65"
          className="logo-line"
          strokeLinecap="round"
          strokeLinejoin="round"
        />
        {/* Letter I represented by the clean central stem at x=50 */}
        <path
          d="M 50 35 V 65"
          className="logo-line logo-line-center"
          strokeLinecap="round"
        />
      </svg>
    </div>
  );
};

export default Logo;
