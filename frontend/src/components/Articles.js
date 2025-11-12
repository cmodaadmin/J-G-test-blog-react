import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';

const Articles = ({ loggedIn }) => {
  const [articles, setArticles] = useState([]);
  const navigate = useNavigate();

  useEffect(() => {
    if (!loggedIn) {
      navigate('/login');
      return;
    }

    const fetchArticles = async () => {
      const response = await fetch('http://localhost:8000/api/articles.php');
      const data = await response.json();
      setArticles(data);
    };

    fetchArticles();
  }, [loggedIn, navigate]);

  return (
    <div className="container mt-5">
      <h2>Articles</h2>
      <div className="row">
        {articles.map((article) => (
          <div className="col-md-4 mb-4" key={article.id}>
            <div className="card">
              <div className="card-body">
                <h5 className="card-title">{article.title}</h5>
                <p className="card-text">{article.content}</p>
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

export default Articles;
