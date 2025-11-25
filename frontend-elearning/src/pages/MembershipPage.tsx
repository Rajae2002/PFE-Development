import React from 'react';
import Navbar from '../components/NavBar';
import PacksSection from '../components/membership/PacksSection';
import TestimonialsSection from '../components/membership/TestimonialsSection';
import { useLocation } from 'react-router-dom';


export default function MembershipPage() {
  const location = useLocation();
  const searchParams = new URLSearchParams(location.search);
  const apprenantId = searchParams.get('apprenant_id');
  return (
    <div className="min-h-screen flex flex-col">
      <Navbar  />
      <main className="flex-grow">
        <PacksSection apprenantId={apprenantId}/>
        <TestimonialsSection />
      </main>
    </div>
  );
}
