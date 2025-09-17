import React from "react";
import DarkModeToggle from "../components/DarkModeToggle";

function Home() {
  return (
    <div className="p-6">
      <h1 className="text-3xl font-bold">Welcome to EduStream</h1>
      <p className="mt-2">Your platform for interactive online learning.</p>
      <div className="mt-4">
        <DarkModeToggle />
      </div>
    </div>
  );
}

export default Home;
