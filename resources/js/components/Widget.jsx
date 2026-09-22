import React from "react";

const Widget = ({ title, value }) => (
  <div
    style={{
      background: "#ffe6f2",
      borderRadius: "12px",
      padding: "20px",
      textAlign: "center",
      boxShadow: "0 2px 6px rgba(255,182,193,0.4)",
    }}
  >
    <h6 style={{ color: "#ff69b4" }}>{title}</h6>
    <h3 style={{ fontWeight: "bold" }}>{value}</h3>
  </div>
);

export default Widget;
