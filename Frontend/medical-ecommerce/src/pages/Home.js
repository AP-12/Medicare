import React from 'react';
import { Link } from 'react-router-dom';
import medicines from '../data/medicines';
import MedicineCard from '../components/MedicineCard';
import { useCart } from '../context/CartContext';

const Section = ({ title, items, link }) => (
  <section className="mb-8">
    <div className="flex justify-between items-center mb-4">
      <h2 className="text-xl font-semibold">
        {title} <span className="text-gray-500 text-base">({items.length})</span>
      </h2>
      <Link to={link}>
        <button className="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
          See More
        </button>
      </Link>
    </div>
    <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      {items.slice(0, 4).map(item => (
        <MedicineCard key={item.id} medicine={item} />
      ))}
    </div>
  </section>
);

const Home = () => {
  const { cart } = useCart();
  const totalCartItems = cart.reduce((acc, item) => acc + item.quantity, 0);

  return (
    <div>
      <div className="flex justify-between items-center mb-8">
        <h1 className="text-3xl font-bold text-blue-600">MediStore</h1>
        <Link to="/cart">
          <button className="relative bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            🛒 Cart
            {totalCartItems > 0 && (
              <span className="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">
                {totalCartItems}
              </span>
            )}
          </button>
        </Link>
      </div>

      <Section title="Indian MNC" items={medicines.indianMnc} link="/category/indianMnc" />
      <Section title="Foreign MNC" items={medicines.foreignMnc} link="/category/foreignMnc" />
      <Section title="Homeopathic" items={medicines.homeopathic} link="/category/homeopathic" />
    </div>
  );
};

export default Home;