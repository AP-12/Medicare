import React from 'react';
import { Link } from 'react-router-dom';
import { useCart } from '../context/CartContext';

const MedicineCard = ({ medicine }) => {
  const { cart, addToCart, removeFromCart, updateQuantity } = useCart();
  const cartItem = cart.find(item => item.id === medicine.id);
  const quantity = cartItem ? cartItem.quantity : 0;

  const handleAdd = () => addToCart(medicine);
  const handleIncrement = () => updateQuantity(medicine.id, quantity + 1);
  const handleDecrement = () => {
    if (quantity === 1) {
      removeFromCart(medicine.id);
    } else {
      updateQuantity(medicine.id, quantity - 1);
    }
  };

  return (
    <div className="border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
      <Link to={`/medicine/${medicine.id}`} className="block p-4">
        <img
          src={medicine.image}
          alt={medicine.name}
          className="w-full h-40 object-cover rounded"
        />
        <h3 className="mt-2 text-lg font-medium">{medicine.name}</h3>
        <p className="text-gray-600 text-sm"><span className="font-semibold">Company:</span> {medicine.company}</p>
        <div className="mt-2 flex justify-between items-center">
          <span className="text-blue-600 font-bold">₹{medicine.price}</span>
          <span className="text-gray-400 line-through text-sm">₹{medicine.mrp}</span>
        </div>
      </Link>

      <div className="p-4 border-t border-gray-100">
        {quantity === 0 ? (
          <button
            onClick={handleAdd}
            className="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded transition-colors"
          >
            Add to Cart
          </button>
        ) : (
          <div className="flex items-center justify-center space-x-3">
            <button
              onClick={handleDecrement}
              className="w-8 h-8 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded"
            >
              -
            </button>
            <span className="font-medium">{quantity}</span>
            <button
              onClick={handleIncrement}
              className="w-8 h-8 flex items-center justify-center bg-green-500 hover:bg-green-600 text-white rounded"
            >
              +
            </button>
          </div>
        )}
      </div>
    </div>
  );
};

export default MedicineCard;