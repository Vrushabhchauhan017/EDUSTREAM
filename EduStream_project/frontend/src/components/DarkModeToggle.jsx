import React, { useState, useEffect } from "react";

function DarkModeToggle() {
  const [dark, setDark] = useState(false);

  useEffect(() => {
    document.body.classList.toggle("bg-gray-900", dark);
    document.body.classList.toggle("text-white", dark);
  }, [dark]);

  return (
    <button
      onClick={() => setDark(!dark)}
      className="px-4 py-2 bg-gray-700 text-white rounded"
    >
      {dark ? "Light Mode" : "Dark Mode"}
    </button>
  );
}

export default DarkModeToggle;
