import React from "react";

const Card = ({ title, children }) => (
  <div
    style={{
      background: "white",
      borderRadius: "12px",
      padding: "20px",
      marginBottom: "15px",
      boxShadow: "0 2px 10px rgba(0,0,0,0.08)",
    }}
  >
    <h5 style={{ color: "#ff69b4", marginBottom: "10px" }}>{title}</h5>
    {children}
  </div>
);

export default Card;
