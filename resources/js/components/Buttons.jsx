import React from "react";

export default function Button({ text = "Klik Aku 💖", onClick }) {
  return (
    <button
      onClick={onClick}
      className="bg-pink-500 hover:bg-pink-600 text-white font-semibold px-4 py-2 rounded-lg shadow-md transition"
    >
      {text}
    </button>
  );
}
