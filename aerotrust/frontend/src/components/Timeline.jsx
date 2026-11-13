const Timeline = ({ timeline }) => {
  return (
    <div className="space-y-4">
      {timeline.map((item, index) => (
        <div key={index} className="flex items-start">
          <div className="flex flex-col items-center mr-4">
            <div className="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white font-bold">
              {index + 1}
            </div>
            {index < timeline.length - 1 && (
              <div className="w-0.5 h-12 bg-gray-300 my-1"></div>
            )}
          </div>
          <div className="flex-1 bg-gray-50 p-4 rounded-lg">
            <h4 className="font-semibold text-gray-800">{item.step}</h4>
            <p className="text-sm text-gray-600 mt-1">{item.result}</p>
          </div>
        </div>
      ))}
    </div>
  )
}

export default Timeline
