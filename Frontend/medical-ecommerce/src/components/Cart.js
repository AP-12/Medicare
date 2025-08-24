import React from 'react';
import { useCart } from '../context/CartContext';
import { Link } from 'react-router-dom';

const CartPage = () => {
  const { cart, removeFromCart, updateQuantity, clearCart } = useCart();

  const totalPrice = cart.reduce((acc, item) => acc + item.price * item.quantity, 0);

  if (cart.length === 0) {
    return (
      <div className="text-center py-8">
        <h3 className="text-xl font-semibold">Your cart is empty.</h3>
        <Link to="/" className="text-blue-500 hover:underline mt-4 inline-block">
          Continue Shopping
        </Link>
      </div>
    );
  }

  const handleDecrement = (item) => {
    if (item.quantity === 1) {
      removeFromCart(item.id);
    } else {
      updateQuantity(item.id, item.quantity - 1);
    }
  };

  const handleIncrement = (item) => {
    updateQuantity(item.id, item.quantity + 1);
  };

  return (
    <div>
      <h2 className="text-2xl font-bold mb-6">Your Cart</h2>
      <div className="overflow-x-auto">
        <table className="min-w-full bg-white border border-gray-200">
          <thead className="bg-gray-50">
            <tr>
              <th className="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
              <th className="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
              <th className="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
              <th className="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
              <th className="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
              <th className="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody>
            {cart.map(item => (
              <tr key={item.id} className="hover:bg-gray-50">
                <td className="px-6 py-4 border-b border-gray-200">{item.name}</td>
                <td className="px-6 py-4 border-b border-gray-200">{item.company}</td>
                <td className="px-6 py-4 border-b border-gray-200">₹{item.price}</td>
                <td className="px-6 py-4 border-b border-gray-200">
                  <div className="flex items-center space-x-2">
                    <button
                      onClick={() => handleDecrement(item)}
                      className="w-8 h-8 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded"
                    >
                      -
                    </button>
                    <span>{item.quantity}</span>
                    <button
                      onClick={() => handleIncrement(item)}
                      className="w-8 h-8 flex items-center justify-center bg-green-500 hover:bg-green-600 text-white rounded"
                    >
                      +
                    </button>
                  </div>
                </td>
                <td className="px-6 py-4 border-b border-gray-200">₹{item.price * item.quantity}</td>
                <td className="px-6 py-4 border-b border-gray-200">
                  <button 
                    onClick={() => removeFromCart(item.id)} 
                    className="text-red-500 hover:text-red-700"
                  >
                    Remove
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="mt-6 flex justify-between items-center">
        <h3 className="text-xl font-semibold">Total Price: ₹{totalPrice}</h3>
        <div className="space-x-4">
          <button
            onClick={clearCart}
            className="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded"
          >
            Clear Cart
          </button>
          <Link 
            to="/checkout" 
            className="ml-4 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-md"
          >
            Proceed to Checkout
          </Link>
        </div>
      </div>
    </div>
  );
};

export default CartPage;