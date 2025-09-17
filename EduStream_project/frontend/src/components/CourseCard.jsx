import React from "react";

function CourseCard({ course }) {
  return (
    <div className="border rounded-lg p-4 shadow-md bg-white">
      <h2 className="font-bold text-lg">{course.title}</h2>
      <p className="text-sm text-gray-600">{course.description}</p>
      <p className="text-blue-600 font-semibold mt-2">${course.price}</p>
    </div>
  );
}

export default CourseCard;
