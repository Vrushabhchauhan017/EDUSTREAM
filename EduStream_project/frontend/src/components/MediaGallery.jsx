import React from "react";

function MediaGallery({ items }) {
  return (
    <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
      {items.map((item, index) => (
        <div key={index} className="border rounded-md p-2">
          <img src={item} alt="gallery" className="w-full h-32 object-cover rounded" />
        </div>
      ))}
    </div>
  );
}

export default MediaGallery;
