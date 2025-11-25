export default function TestimonialsSection() {
  return (
    <section className="py-16 bg-orange-100">
      <h2 className="text-3xl text-center font-bold text-gray-800 mb-12">What our students say</h2>
      <div className="flex justify-center gap-8">
        {/* Hardcoded for now, you can fetch from backend later */}
        {[1, 2, 3].map((id) => (
          <div key={id} className="bg-white p-6 rounded-lg shadow-lg text-center max-w-xs">
            <img
              src="/images/jb.webp"
              alt="Student"
              className="w-24 h-24 rounded-full mx-auto mb-4"
            />
            <h3 className="text-lg font-semibold mb-2">Hamid</h3>
            <p className="text-gray-600 italic">"Best experience ever!"</p>
          </div>
        ))}
      </div>
    </section>
  );
}
