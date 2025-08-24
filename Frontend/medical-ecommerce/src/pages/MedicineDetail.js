import React from 'react';
import { useParams, Link } from 'react-router-dom';
import { useCart } from '../context/CartContext';
import medicines from '../data/medicines';

const MedicineDetail = () => {
  const { id } = useParams();
  const { cart, addToCart, removeFromCart, updateQuantity } = useCart();
  
  // Find the medicine by ID
  let medicine = null;
  for (const category in medicines) {
    medicine = medicines[category].find(item => item.id.toString() === id);
    if (medicine) break;
  }


  if (!medicine) {
    return (
      <div className="min-h-screen flex flex-col items-center justify-center p-8">
        <h2 className="text-2xl font-bold text-gray-800 mb-4">Medicine not found</h2>
        <Link to="/" className="text-blue-600 hover:underline">
          Return to Home
        </Link>
      </div>
    );
  }

  const cartItem = cart.find(item => item.id.toString() === id);
  const quantity = cartItem ? cartItem.quantity : 0;
const handleAdd = () => addToCart({ 
  ...medicine, 
  quantity: 1,
  id: medicine.id // Keep original numeric ID
});

const handleIncrement = () => {
  // Use medicine.id (number) instead of id (string)
  updateQuantity(medicine.id, quantity + 1);
};

const handleDecrement = () => {
  if (quantity === 1) {
    removeFromCart(medicine.id);
  } else {
    updateQuantity(medicine.id, quantity - 1);
  }
};



  // Calculate savings
  const savings = medicine.mrp - medicine.price;
  const savingsPercentage = Math.round((savings / medicine.mrp) * 100);


  return (
    <div className="container mx-auto px-4 py-8 min-h-screen">
      {/* Breadcrumb Navigation */}
      <nav className="flex mb-6" aria-label="Breadcrumb">
        <ol className="inline-flex items-center space-x-1 md:space-x-3">
          <li className="inline-flex items-center">
            <Link to="/" className="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
              Home
            </Link>
          </li>
          {/* <li>
            <div className="flex items-center">
              <svg className="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="m1 9 4-4-4-4"/>
              </svg>
              <Link to={`/category/${medicine.category?.toLowerCase() || 'indianMnc'}`} className="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                {medicine.category || 'Indian MNC'}
              </Link>
            </div>
          </li> */}
          <li aria-current="page">
            <div className="flex items-center">
              <svg className="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="m1 9 4-4-4-4"/>
              </svg>
              <span className="ml-1 text-sm font-medium text-gray-500 md:ml-2">{medicine.name}</span>
            </div>
          </li>
        </ol>
      </nav>

      <div className="flex flex-col md:flex-row gap-8">
        {/* Medicine Image */}
        <div className="md:w-1/2">
          <div className="bg-white rounded-lg shadow-md p-4 border border-gray-200">
            <img
              src={medicine.image}
              alt={medicine.name}
              className="w-full h-auto max-h-96 object-contain rounded-lg"
            />
            {medicine.rating && (
              <div className="mt-4 flex items-center">
                <div className="flex items-center">
                  {[...Array(5)].map((_, i) => (
                    <svg
                      key={i}
                      className={`w-5 h-5 ${i < Math.floor(medicine.rating) ? 'text-yellow-400' : 'text-gray-300'}`}
                      fill="currentColor"
                      viewBox="0 0 20 20"
                    >
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                  ))}
                </div>
                <span className="ml-2 text-gray-600">{medicine.rating.toFixed(1)}</span>
              </div>
            )}
          </div>
        </div>

        {/* Medicine Details */}
        <div className="md:w-1/2">
          <div className="bg-white rounded-lg shadow-md p-6 border border-gray-200">
            <h1 className="text-3xl font-bold text-gray-800">{medicine.name}</h1>
            <p className="text-gray-600 mt-2">By {medicine.company}</p>
            
            {medicine.prescription && (
              <div className="mt-3 bg-yellow-50 border-l-4 border-yellow-400 p-2">
                <div className="flex">
                  <div className="flex-shrink-0">
                    <svg className="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                      <path fillRule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clipRule="evenodd" />
                    </svg>
                  </div>
                  <div className="ml-3">
                    <p className="text-sm text-yellow-700">
                      <span className="font-medium">Prescription required!</span> Consult your doctor before use.
                    </p>
                  </div>
                </div>
              </div>
            )}

            <div className="mt-6">
              <div className="flex items-center gap-4">
                <span className="text-2xl font-bold text-blue-600">₹{medicine.price}</span>
                {medicine.mrp && (
                  <span className="text-lg text-gray-400 line-through">₹{medicine.mrp}</span>
                )}
                {savings > 0 && (
                  <span className="text-sm bg-green-100 text-green-800 px-2 py-1 rounded">
                    Save ₹{savings} ({savingsPercentage}%)
                  </span>
                )}
              </div>

              <div className="mt-6">
                <h2 className="text-xl font-semibold border-b pb-2">Description</h2>
                <p className="mt-2 text-gray-700">{medicine.description || 'No description available.'}</p>
              </div>

              {medicine.benefits?.length > 0 && (
                <div className="mt-6">
                  <h2 className="text-xl font-semibold border-b pb-2">Key Benefits</h2>
                  <ul className="mt-2 list-disc pl-5 space-y-1 text-gray-700">
                    {medicine.benefits.map((benefit, index) => (
                      <li key={index}>{benefit}</li>
                    ))}
                  </ul>
                </div>
              )}

              <div className="mt-6">
                <h2 className="text-xl font-semibold border-b pb-2">Dosage</h2>
                <p className="mt-2 text-gray-700">{medicine.dosage || 'Consult your doctor for dosage information.'}</p>
              </div>

              {/* Add to Cart Section */}
              <div className="mt-8">
                {quantity === 0 ? (
                  <button
                    onClick={handleAdd}
                    className="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-md transition-colors flex items-center justify-center gap-2"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                    </svg>
                    Add to Cart
                  </button>
                ) : (
                  <div className="flex items-center gap-4">
                    <button
                      onClick={handleDecrement}
                      className="w-10 h-10 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-full transition-colors"
                    >
                      -
                    </button>
                    <span className="text-xl font-medium min-w-[2rem] text-center">{quantity}</span>
                    <button
                      onClick={handleIncrement}
                      className="w-10 h-10 flex items-center justify-center bg-green-500 hover:bg-green-600 text-white rounded-full transition-colors"
                    >
                      +
                    </button>
                    <span className="ml-4 text-gray-700">
                      Total: <span className="font-bold">₹{(medicine.price * quantity).toFixed(2)}</span>
                    </span>
                  </div>
                )}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Additional Information Section */}
      <div className="mt-12 bg-white rounded-lg shadow-md p-6 border border-gray-200">
        <h2 className="text-2xl font-bold border-b pb-2">Additional Information</h2>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
          <div>
            <h3 className="font-semibold text-lg">Composition</h3>
            <p className="text-gray-700 mt-1">{medicine.composition || 'Not specified'}</p>
          </div>
          <div>
            <h3 className="font-semibold text-lg">Manufacturer</h3>
            <p className="text-gray-700 mt-1">{medicine.manufacturer || medicine.company}</p>
          </div>
          <div>
            <h3 className="font-semibold text-lg">Expiry Date</h3>
            <p className="text-gray-700 mt-1">{medicine.expiry || 'See packaging'}</p>
          </div>
          <div>
            <h3 className="font-semibold text-lg">Storage</h3>
            <p className="text-gray-700 mt-1">{medicine.storage || 'Store in a cool dry place'}</p>
          </div>
          {medicine.sideEffects && (
            <div className="md:col-span-2">
              <h3 className="font-semibold text-lg">Side Effects</h3>
              <p className="text-gray-700 mt-1">{medicine.sideEffects}</p>
            </div>
          )}
        </div>
      </div>

      {/* Safety Information */}
      <div className="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 className="font-bold text-blue-800">Safety Information</h3>
        <ul className="mt-2 text-blue-700 text-sm list-disc pl-5 space-y-1">
          <li>Read the label carefully before use</li>
          <li>Keep out of reach of children</li>
          <li>Store in original packaging</li>
          {medicine.prescription && (
            <li>Do not take without medical supervision</li>
          )}
          <li>Do not use after expiry date</li>
        </ul>
      </div>
    </div>
  );
};

export default MedicineDetail;