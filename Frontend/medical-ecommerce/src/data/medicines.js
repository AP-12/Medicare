const medicines = {
  indianMnc: [
    {
      id: 1,
      name: "Paracetamol",
      company: "Sun Pharma",
      price: 20,
      mrp: 25,
      image: "https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
      description: "Effective relief from fever and mild to moderate pain.",
      benefits: [
        "Reduces fever quickly",
        "Relieves headache and body ache",
        "Suitable for adults and children"
      ],
      dosage: "1 tablet every 4-6 hours (max 4 tablets in 24 hours)",
      composition: "Paracetamol 500mg",
      manufacturer: "Sun Pharmaceutical Industries Ltd.",
      expiry: "36 months from manufacture",
      storage: "Store below 30°C, protect from moisture",
      prescription: false,
      category: "Fever & Pain",
      discount: 20,
      rating: 4.5,
      sideEffects: "Rare when taken as directed"
    },
    {
      id: 2,
      name: "Amlodipine",
      company: "Cipla",
      price: 35,
      mrp: 40,
      image: "https://images.pexels.com/photos/5723378/pexels-photo-5723378.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=500&w=500",
      description: "Calcium channel blocker for hypertension and angina.",
      benefits: [
        "Lowers high blood pressure",
        "Reduces chest pain (angina)",
        "Improves blood flow"
      ],
      dosage: "5mg once daily (as prescribed)",
      composition: "Amlodipine Besylate 5mg",
      manufacturer: "Cipla Ltd.",
      expiry: "24 months from manufacture",
      storage: "Store at room temperature",
      prescription: true,
      category: "Cardiovascular",
      discount: 12.5,
      rating: 4.2,
      sideEffects: "Swelling, dizziness, flushing"
    },
    {
      id: 3,
      name: "Omeprazole",
      company: "Dr. Reddy's",
      price: 45,
      mrp: 55,
      image: "https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
      description: "Proton pump inhibitor for acid-related stomach problems.",
      benefits: [
        "Treats heartburn and GERD",
        "Heals acid damage to stomach",
        "Prevents stomach ulcers"
      ],
      dosage: "20mg once daily before meal",
      composition: "Omeprazole 20mg",
      manufacturer: "Dr. Reddy's Laboratories",
      expiry: "24 months from manufacture",
      storage: "Store below 25°C",
      prescription: false,
      category: "Acidity",
      discount: 18.2,
      rating: 4.3,
      sideEffects: "Headache, nausea, diarrhea"
    },
    {
      id: 4,
      name: "Cetirizine",
      company: "Zydus Cadila",
      price: 15,
      mrp: 20,
      image: "https://images.pexels.com/photos/593451/pexels-photo-593451.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=500&w=500",
      description: "Antihistamine for allergy relief and skin conditions.",
      benefits: [
        "Relieves hay fever symptoms",
        "Treats allergic skin reactions",
        "Non-drowsy formula"
      ],
      dosage: "10mg once daily",
      composition: "Cetirizine Hydrochloride 10mg",
      manufacturer: "Zydus Cadila",
      expiry: "36 months from manufacture",
      storage: "Store in cool dry place",
      prescription: false,
      category: "Allergy",
      discount: 25,
      rating: 4.1,
      sideEffects: "Dry mouth, mild drowsiness"
    }
  ],
  foreignMnc: [
    {
      id: 21,
      name: "Lipitor",
      company: "Pfizer",
      price: 150,
      mrp: 180,
      image: "https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
      description: "Statin medication to lower cholesterol and triglycerides.",
      benefits: [
        "Lowers bad cholesterol (LDL)",
        "Raises good cholesterol (HDL)",
        "Reduces risk of heart attack"
      ],
      dosage: "10mg once daily (as prescribed)",
      composition: "Atorvastatin Calcium 10mg",
      manufacturer: "Pfizer Inc.",
      expiry: "24 months from manufacture",
      storage: "Store below 30°C",
      prescription: true,
      category: "Cholesterol",
      discount: 16.7,
      rating: 4.6,
      sideEffects: "Muscle pain, digestive problems"
    },
    {
      id: 22,
      name: "Advil",
      company: "GSK",
      price: 120,
      mrp: 140,
      image: "https://images.pexels.com/photos/5723376/pexels-photo-5723376.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=500&w=500",
      description: "Ibuprofen for pain relief, fever reduction, and inflammation.",
      benefits: [
        "Fast-acting pain relief",
        "Reduces inflammation",
        "Lowers fever"
      ],
      dosage: "200-400mg every 4-6 hours",
      composition: "Ibuprofen 200mg",
      manufacturer: "GlaxoSmithKline",
      expiry: "36 months from manufacture",
      storage: "Store at room temperature",
      prescription: false,
      category: "Pain Relief",
      discount: 14.3,
      rating: 4.4,
      sideEffects: "Stomach pain, heartburn"
    },
    {
      id: 23,
      name: "Xanax",
      company: "Pfizer",
      price: 200,
      mrp: 250,
      image: "https://images.unsplash.com/photo-1592111237130-57e50e9a4117?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
      description: "Benzodiazepine for anxiety and panic disorders.",
      benefits: [
        "Rapid relief from anxiety",
        "Treats panic attacks",
        "Muscle relaxant properties"
      ],
      dosage: "0.25-0.5mg 3 times daily (as prescribed)",
      composition: "Alprazolam 0.5mg",
      manufacturer: "Pfizer Inc.",
      expiry: "24 months from manufacture",
      storage: "Store below 25°C",
      prescription: true,
      category: "Anxiety",
      discount: 20,
      rating: 4.2,
      sideEffects: "Drowsiness, dizziness, confusion"
    },
    {
      id: 24,
      name: "Zoloft",
      company: "Pfizer",
      price: 180,
      mrp: 210,
      image: "https://images.pexels.com/photos/159211/medical-tablets-drugs-xanax-159211.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=500&w=500",
      description: "SSRI antidepressant for depression and anxiety disorders.",
      benefits: [
        "Treats major depressive disorder",
        "Helps with OCD and PTSD",
        "Improves mood and energy"
      ],
      dosage: "50mg once daily (as prescribed)",
      composition: "Sertraline Hydrochloride 50mg",
      manufacturer: "Pfizer Inc.",
      expiry: "24 months from manufacture",
      storage: "Store at room temperature",
      prescription: true,
      category: "Antidepressant",
      discount: 14.3,
      rating: 4.3,
      sideEffects: "Nausea, insomnia, dry mouth"
    }
  ],
  homeopathic: [
    {
      id: 41,
      name: "Arnica Montana",
      company: "SBL",
      price: 55,
      mrp: 65,
      image: "https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
      description: "Homeopathic remedy for bruises, sprains and muscle pain.",
      benefits: [
        "Relieves pain from injuries",
        "Reduces swelling and bruising",
        "Speeds up healing"
      ],
      dosage: "4 pellets 3 times daily",
      composition: "Arnica Montana 30C",
      manufacturer: "SBL Pvt. Ltd.",
      expiry: "60 months from manufacture",
      storage: "Store in cool dry place",
      prescription: false,
      category: "Pain Relief",
      discount: 15.4,
      rating: 4.3,
      sideEffects: "Rare when taken as directed"
    },
    {
      id: 42,
      name: "Nux Vomica",
      company: "Himalaya",
      price: 60,
      mrp: 75,
      image: "https://images.pexels.com/photos/534263/pexels-photo-534263.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=500&w=500",
      description: "For digestive issues, hangovers, and stress-related problems.",
      benefits: [
        "Relieves indigestion",
        "Helps with nausea",
        "Reduces effects of overeating"
      ],
      dosage: "5 drops in water 3 times daily",
      composition: "Nux Vomica 6X",
      manufacturer: "Himalaya Wellness",
      expiry: "48 months from manufacture",
      storage: "Store away from sunlight",
      prescription: false,
      category: "Digestive",
      discount: 20,
      rating: 4.0,
      sideEffects: "None reported"
    },
    {
      id: 43,
      name: "Rhus Tox",
      company: "Bakson",
      price: 65,
      mrp: 80,
      image: "https://images.unsplash.com/photo-1519730722595-a5ff788dea41?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
      description: "For joint pain, stiffness, and rheumatic conditions.",
      benefits: [
        "Relieves arthritis pain",
        "Reduces stiffness in joints",
        "Improves mobility"
      ],
      dosage: "4 pellets twice daily",
      composition: "Rhus Toxicodendron 30C",
      manufacturer: "Bakson's Homoeopathy",
      expiry: "60 months from manufacture",
      storage: "Store in cool place",
      prescription: false,
      category: "Joint Pain",
      discount: 18.8,
      rating: 4.2,
      sideEffects: "None reported"
    },
    {
      id: 44,
      name: "Ignatia Amara",
      company: "SBL",
      price: 50,
      mrp: 60,
      image: "https://images.pexels.com/photos/415825/pexels-photo-415825.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=500&w=500",
      description: "For emotional distress, grief, and nervousness.",
      benefits: [
        "Helps cope with grief",
        "Reduces emotional sensitivity",
        "Calms nervous system"
      ],
      dosage: "5 drops in water as needed",
      composition: "Ignatia Amara 200C",
      manufacturer: "SBL Pvt. Ltd.",
      expiry: "48 months from manufacture",
      storage: "Store away from strong odors",
      prescription: false,
      category: "Emotional Wellbeing",
      discount: 16.7,
      rating: 4.1,
      sideEffects: "None reported"
    }
  ]
};

export default medicines;