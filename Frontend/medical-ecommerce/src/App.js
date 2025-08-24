import React from 'react';
import { BrowserRouter as Router, Routes, Route, Link } from 'react-router-dom';
import { CartProvider } from './context/CartContext';

import Home from './pages/Home';
import CategoryPage from './pages/CategoryPage';
import CartPage from './components/Cart';
import MedicineDetail from './pages/MedicineDetail';
import Checkout from './pages/Checkout';

function App() {
  return (
    <CartProvider>
      <Router>
        <nav className="p-4 border-b border-gray-200 bg-blue-600 text-white">
          <div className="container mx-auto flex justify-between items-center">
            <Link to="/" className="text-xl font-bold">MediStore</Link>
            <div className="space-x-4">
              <Link to="/" className="hover:underline">Home</Link>
              <Link to="/cart" className="hover:underline">Cart</Link>
            </div>
          </div>
        </nav>
        <main className="container mx-auto p-4">
          <Routes>
            <Route path="/" element={<Home />} />
            <Route path="/category/:categoryName" element={<CategoryPage />} />
            <Route path="/cart" element={<CartPage />} />
            // Add this new route to your existing Routes
            <Route path="/medicine/:id" element={<MedicineDetail />} />
            // Add this with your other routes
            <Route path="/checkout" element={<Checkout />} />
          </Routes>
        </main>
      </Router>
    </CartProvider>
  );
}

export default App;