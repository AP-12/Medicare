import React, { useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import medicines from '../data/medicines';
import MedicineCard from '../components/MedicineCard';
import { useCart } from '../context/CartContext';

const CategoryPage = () => {
  const { categoryName } = useParams();
  const categoryMedicines = medicines[categoryName] || [];

  const [searchTerm, setSearchTerm] = useState('');
  const [selectedCompany, setSelectedCompany] = useState('');
  const [filteredResults, setFilteredResults] = useState(categoryMedicines);

  const { cart } = useCart();
  const totalCartItems = cart.reduce((acc, item) => acc + item.quantity, 0);

  const companies = Array.from(new Set(categoryMedicines.map(med => med.company)));

  const handleFilter = () => {
    const filtered = categoryMedicines.filter(med => {
      const matchesSearch =
        med.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        med.company.toLowerCase().includes(searchTerm.toLowerCase());
      const matchesCompany = selectedCompany ? med.company === selectedCompany : true;
      return matchesSearch && matchesCompany;
    });
    setFilteredResults(filtered);
  };

  const handleClear = () => {
    setSearchTerm('');
    setSelectedCompany('');
    setFilteredResults(categoryMedicines);
  };

  if (!categoryMedicines.length) {
    return <h3 className="text-xl">No medicines found for category "{categoryName}"</h3>;
  }

  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h2 className="text-2xl font-bold capitalize">
          {categoryName.replace(/([A-Z])/g, ' $1').trim()}
        </h2>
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

      <div className="mb-6 flex flex-wrap gap-3">
        <input
          type="text"
          placeholder="Search by name or company..."
          value={searchTerm}
          onChange={e => setSearchTerm(e.target.value)}
          className="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <select
          value={selectedCompany}
          onChange={e => setSelectedCompany(e.target.value)}
          className="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">All Companies</option>
          {companies.map((company, idx) => (
            <option key={idx} value={company}>{company}</option>
          ))}
        </select>

        <button
          onClick={handleFilter}
          className="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded"
        >
          Filter
        </button>

        <button
          onClick={handleClear}
          className="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded"
        >
          Clear Filters
        </button>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        {filteredResults.length > 0 ? (
          filteredResults.map(med => <MedicineCard key={med.id} medicine={med} />)
        ) : (
          <p className="text-lg">No medicines match your filters.</p>
        )}
      </div>
    </div>
  );
};

export default CategoryPage;